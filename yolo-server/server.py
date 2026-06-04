from __future__ import annotations

import json
import socket
import tempfile
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from typing import Any

from ultralytics import YOLO

from detect import build_detection, resolve_model_path, FALLBACK_CLASSES, LABEL_ALIASES



BASE_DIR = Path(__file__).resolve().parent
PREDICT_CONFIDENCE = 0.4
PREDICT_IOU = 0.45

# Load model once at startup
MODEL_PATH = None
MODEL = None
CLASS_NAMES = None
KNOWN_LABELS = None

def load_model():
    global MODEL_PATH, MODEL, CLASS_NAMES, KNOWN_LABELS
    if MODEL is None:
        MODEL_PATH = resolve_model_path()
        MODEL = YOLO(str(MODEL_PATH))
        CLASS_NAMES = MODEL.names if isinstance(MODEL.names, dict) else dict(enumerate(MODEL.names))
        KNOWN_LABELS = sorted({
            LABEL_ALIASES.get(str(name).strip().lower(), str(name).strip().lower())
            for name in (CLASS_NAMES.values() if CLASS_NAMES else FALLBACK_CLASSES)
        }) or FALLBACK_CLASSES
        print(f"Loaded model: {MODEL_PATH}")

def get_model_and_labels():
    if MODEL is None:
        load_model()
    return MODEL_PATH, MODEL, CLASS_NAMES, KNOWN_LABELS


def build_payload(image_path: Path) -> dict[str, Any]:
    model_path, model, class_names, known_labels = get_model_and_labels()
    results = model.predict(
        source=str(image_path),
        imgsz=640,
        conf=PREDICT_CONFIDENCE,
        iou=PREDICT_IOU,
        verbose=False,
    )

    detected_map = {label: False for label in known_labels}
    detections: list[dict[str, Any]] = []
    frame_width = 0
    frame_height = 0

    for result in results:
        if hasattr(result, 'orig_shape') and result.orig_shape:
            frame_height, frame_width = result.orig_shape

        for box in result.boxes:
            detection = build_detection(box, class_names)
            detections.append(detection)
            detected_map[detection['label']] = True

    missing_labels = [label for label, seen in detected_map.items() if not seen]
    missing_count = len(missing_labels)
    alarm_triggered = len(detections) > 0 and missing_count == 0  # Alarm jika APD lengkap

    return {
        'frame': {
            'width': frame_width,
            'height': frame_height,
        },
        'model': model_path.name,
        'detections': detections,
        'detected': detected_map,
        'summary': {
            'total': len(detections),
            'missing_labels': missing_labels,
            'missing_count': missing_count,
            'missing_ppe': len(detections) > 0 and len(missing_labels) > 0,
            'alarm': alarm_triggered,
            'complete_count': 1 if len(detections) > 0 and len(missing_labels) == 0 else 0,
        },
    }


class DetectionRequestHandler(BaseHTTPRequestHandler):
    server_version = 'APDYOLO/1.0'

    def _send_json(self, status: int, payload: dict[str, Any]) -> None:
        body = json.dumps(payload).encode('utf-8')
        try:
            self.send_response(status)
            self.send_header('Content-Type', 'application/json; charset=utf-8')
            self.send_header('Content-Length', str(len(body)))
            self.end_headers()
            self.wfile.write(body)
        except (BrokenPipeError, ConnectionAbortedError, ConnectionResetError, socket.timeout, OSError):
            # Client disconnected before the response could be fully written.
            # This is common when the browser/Laravel request times out or is canceled.
            return

    def do_GET(self) -> None:
        if self.path.rstrip('/') == '/health':
            model_path = get_latest_model()
            self._send_json(
                200,
                {
                    'status': 'ok',
                    'model': model_path.name,
                    'loaded': True,
                },
            )
            return

        self._send_json(404, {'error': 'Not found'})

    def do_POST(self) -> None:
        if self.path.rstrip('/') != '/detect':
            self._send_json(404, {'error': 'Not found'})
            return

        content_type = self.headers.get('Content-Type', '')

        if 'image/jpeg' not in content_type and 'application/octet-stream' not in content_type:
            self._send_json(415, {'error': 'Use raw image/jpeg or application/octet-stream body'})
            return

        content_length = int(self.headers.get('Content-Length', '0') or '0')
        if content_length <= 0:
            self._send_json(422, {'error': 'Image payload is required'})
            return

        image_bytes = self.rfile.read(content_length)
        if not image_bytes:
            self._send_json(422, {'error': 'Image payload is required'})
            return

        with tempfile.NamedTemporaryFile(suffix='.jpg', delete=False) as tmp_file:
            tmp_file.write(image_bytes)
            tmp_path = Path(tmp_file.name)

        try:
            payload = build_payload(tmp_path)
            self._send_json(200, payload)
        except Exception as exc:
            self._send_json(500, {'error': str(exc)})
        finally:
            try:
                tmp_path.unlink(missing_ok=True)
            except Exception:
                pass

    def log_message(self, format: str, *args: Any) -> None:
        return


def main() -> None:
    load_model()  # Load model once at startup
    host = '0.0.0.0'
    port = 8001
    server = ThreadingHTTPServer((host, port), DetectionRequestHandler)
    server.timeout = 30
    print(f'YOLO detection server listening on http://{host}:{port}')
    server.serve_forever()


if __name__ == '__main__':
    main()
