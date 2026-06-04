from pathlib import Path
import json
import sys

from ultralytics import YOLO


BASE_DIR = Path(__file__).resolve().parent
# Model default dipakai jika belum ada hasil training APD yang lebih baru.
DEFAULT_MODEL = BASE_DIR / "yolov8n.pt"
# Cari bobot model hasil training terbaik untuk dipakai saat inferensi.
TRAINING_MODEL_GLOB = "training/**/weights/best.pt"
# Fallback class order must match training/labeling class_id mapping.
FALLBACK_CLASSES = ['orang', 'helm', 'rompi', 'sepatu', 'earmuff', 'masker']
PREDICT_CONFIDENCE = 0.25
PREDICT_IOU = 0.45

LABEL_ALIASES = {
    'person': 'orang',
    'orang': 'orang',
    'helmet': 'helm',
    'helm': 'helm',
    'vest': 'rompi',
    'rompi': 'rompi',
    'shoe': 'sepatu',
    'shoes': 'sepatu',
    'boot': 'sepatu',
    'boots': 'sepatu',
    'sepatu': 'sepatu',
    'earmuff': 'earmuff',
    'earmuffs': 'earmuff',
    'mask': 'masker',
    'masker': 'masker',
}


def resolve_model_path() -> Path:
    trained_models = sorted(
        BASE_DIR.glob(TRAINING_MODEL_GLOB),
        key=lambda path: path.stat().st_mtime,
        reverse=True,
    )

    if trained_models:
        return trained_models[0]

    return DEFAULT_MODEL


def build_detection(box, class_names):
    cls_index = int(box.cls[0])
    raw_label = str(class_names.get(cls_index, str(cls_index))).strip().lower()
    label = LABEL_ALIASES.get(raw_label, raw_label)
    confidence = float(box.conf[0]) if box.conf is not None else 0.0
    x1, y1, x2, y2 = [float(value) for value in box.xyxy[0].tolist()]

    return {
        "label": label,
        "raw_label": raw_label,
        "class_id": cls_index,
        "confidence": round(confidence, 4),
        "bbox": {
            "x1": round(x1, 3),  # Increased precision for better accuracy
            "y1": round(y1, 3),
            "x2": round(x2, 3),
            "y2": round(y2, 3),
            "width": round(x2 - x1, 3),
            "height": round(y2 - y1, 3),
        },
    }


def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Image path argument is required."}))
        return

    image_path = Path(sys.argv[1]).resolve()
    # Titik pemilihan file model citra yang akan dipakai untuk deteksi.
    model_path = resolve_model_path()
    # Titik pemuatan model citra YOLO ke memori.
    model = YOLO(str(model_path))
    # Titik inferensi: gambar input dijalankan ke model citra.
    results = model.predict(
        source=str(image_path),
        imgsz=640,
        conf=PREDICT_CONFIDENCE,
        iou=PREDICT_IOU,
        verbose=False,
    )

    class_names = model.names if isinstance(model.names, dict) else dict(enumerate(model.names))
    known_labels = list(class_names.values()) or FALLBACK_CLASSES
    detected_map = {label: False for label in known_labels}
    detections = []
    frame_width = 0
    frame_height = 0

    for result in results:
        if hasattr(result, "orig_shape") and result.orig_shape:
            frame_height, frame_width = result.orig_shape

        for box in result.boxes:
            detection = build_detection(box, class_names)
            detections.append(detection)
            detected_map[detection["label"]] = True

    missing_labels = [label for label, seen in detected_map.items() if not seen]

    # Alarm triggered only if 2 or more APD items are not detected
    missing_count = len(missing_labels)
    alarm_triggered = len(detections) > 0 and missing_count >= 2

    payload = {
        "frame": {
            "width": frame_width,
            "height": frame_height,
        },
        "model": model_path.name,
        "detections": detections,
        "detected": detected_map,
        "summary": {
            "total": len(detections),
            "missing_labels": missing_labels,
            "missing_count": missing_count,
            "missing_ppe": len(detections) > 0 and len(missing_labels) > 0,
            "alarm": alarm_triggered,
            "complete_count": 1 if len(detections) > 0 and len(missing_labels) == 0 else 0,
        },
    }

    print(json.dumps(payload))


if __name__ == "__main__":
    try:
        main()
    except Exception as exc:
        # Always emit valid JSON on errors so callers can parse the output
        err = {"error": str(exc)}
        try:
            print(json.dumps(err))
        except Exception:
            # Last resort: ensure something printable
            print(json.dumps({"error": "Unknown error"}))
        # Exit with code 0 to ensure CLI callers that only inspect stdout get JSON
        sys.exit(0)