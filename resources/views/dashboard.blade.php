@extends('layout')

@section('title', 'Dashboard - APD Monitoring')

@section('content')
<div class="container-fluid py-4">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <h1 class="mb-0">
                        <i class="bi bi-graph-up me-2"></i>
                        YOLO Monitoring Dashboard
                    </h1>
                </div>
                <div id="yoloServerStatusBox">
                    <span id="yoloServerStatusBadge" class="badge bg-secondary">Cek server YOLO...</span>
                    <button id="testDetectBtn" class="btn btn-sm btn-outline-info ms-2" type="button" title="Deteksi menggunakan gambar uji">
                        <i class="bi bi-play-circle"></i> Test Detection
                    </button>
                    <button id="startYoloServerBtn" class="btn btn-sm btn-outline-light ms-2" type="button">
                        <i class="bi bi-play-circle"></i> Start YOLO Server
                    </button>
                </div>
            </div>
            <p class="text-white">Live APD detection dashboard connected with ESP32-CAM and Laravel.</p>
        </div>
    <script>
    // --- Test Detection Button ---
    document.getElementById('testDetectBtn')?.addEventListener('click', async function() {
        const btn = this;
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Testing...';
        
        try {
            const res = await fetch('/api/test-detect');
            const data = await res.json();
            
            if (res.ok) {
                updateDeteksiAPD(data);
                btn.innerHTML = '<i class="bi bi-check-circle text-success"></i> Done!';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 1000);
            } else {
                alert('Test detection failed: ' + (data.error || 'Unknown error'));
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        } catch (e) {
            alert('Test detection error: ' + e.message);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
    
    // --- Indikator Status YOLO Server ---
    async function checkYoloServerStatus() {
        const badge = document.getElementById('yoloServerStatusBadge');
        if (!badge) return;
        badge.className = 'badge bg-secondary';
        badge.textContent = 'Cek server YOLO...';
        try {
            const res = await fetch('/api/server/status');
            if (!res.ok) throw new Error('Offline');
            const data = await res.json();
            if (data.status === 'healthy' || data.status === 'already_running' || data.status === 'started') {
                badge.className = 'badge bg-success';
                badge.textContent = 'YOLO Server Online';
            } else {
                badge.className = 'badge bg-danger';
                badge.textContent = 'YOLO Server Offline';
            }
        } catch (e) {
            badge.className = 'badge bg-danger';
            badge.textContent = 'YOLO Server Offline';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        checkYoloServerStatus();
        setInterval(checkYoloServerStatus, 5000);

        // Tombol untuk menjalankan YOLO server
        const startBtn = document.getElementById('startYoloServerBtn');
        if (startBtn) {
            startBtn.addEventListener('click', async function() {
                startBtn.disabled = true;
                startBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Starting...';
                try {
                    const res = await fetch('/api/server/start-yolo', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } });
                    if (!res.ok) throw new Error('Gagal menjalankan YOLO server');
                    const data = await res.json();
                    alert(data.message || 'YOLO server dijalankan!');
                } catch (e) {
                    alert('Gagal menjalankan YOLO server: ' + e.message);
                }
                startBtn.disabled = false;
                startBtn.innerHTML = '<i class="bi bi-play-circle"></i> Start YOLO Server';
            });
        }
    });
    </script>
    </div>

    <div class="row g-3 mb-4">
        <!-- Panel Status YOLOv8 -->
         
        <!-- Status YOLOv8 Model panel removed as requested -->
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 text-white bg-primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-uppercase">Total Detect</small>
                            <h3 class="mb-0" id="totalDetect">0</h3>
                        </div>
                        <i class="bi bi-camera-video fs-1 opacity-75"></i>
                    </div>
                    <p class="mb-0 text-white-75">Hitung semua APD terdeteksi</p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 text-white bg-danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-uppercase">Tanpa APD</small>
                            <h3 class="mb-0" id="noAPDCount">0</h3>
                        </div>
                        <i class="bi bi-person-x fs-1 opacity-75"></i>
                    </div>
                    <p class="mb-0 text-white-75">Jumlah tidak memakai APD</p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 text-white bg-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-uppercase">APD Lengkap</small>
                            <h3 class="mb-0" id="apdLengkapCount">0</h3>
                        </div>
                        <i class="bi bi-check2-circle fs-1 opacity-75"></i>
                    </div>
                    <p class="mb-0 text-white-75">Jumlah memakai APD lengkap</p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 text-white bg-warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <small class="text-uppercase">Alarm</small>
                            <h3 class="mb-0" id="alarmCount">0</h3>
                        </div>
                        <i class="bi bi-bell-fill fs-1 opacity-75"></i>
                    </div>
                    <p class="mb-0 text-white-75">Jumlah alarm terdeteksi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card bg-dark text-white h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Frame 1</h5>
                        <small class="text-white">Helm, Rompi, Sepatu, Masker</small>
                    </div>
                    <span class="badge bg-success">Stream 1</span>
                </div>
                <div class="card-body p-0 position-relative" style="min-height: 150px;">

                    <!-- Video webcam (USB/local) -->
                    <video id="localWebcam"
                        width="100%"
                        height="100%"
                        autoplay
                        playsinline
                        muted
                        style="background:#222;object-fit:cover;position:absolute;top:0;left:0;width:100%;height:100%;z-index:2;border-radius:8px;display:none;">
                    </video>
                    <!-- Stream ESP32-CAM (MJPEG) -->
                    <img id="cameraStream"
                        style="background:#222;object-fit:cover;position:absolute;top:0;left:0;width:100%;height:100%;z-index:2;border-radius:8px;display:none;"
                        alt="ESP32-CAM Stream" />
                    <!-- Error message for webcam -->
                    <div id="webcamError" class="alert alert-danger text-center mt-2" style="display:none;position:absolute;top:10px;left:10px;z-index:10;width:90%;"></div>

                    <div id="streamLoading" class="d-flex align-items-center justify-content-center h-100 text-white">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Loading camera stream...</p>
                        </div>
                    </div>

                                <canvas id="detectionOverlay1"
                                    class="position-absolute top-0 start-0"
                                    style="pointer-events: none; z-index: 10;"></canvas>
                                    
<script>
// --- Deteksi APD: Fetch dan Render ---
let isDetecting = false;
async function fetchDeteksiAPD() {
    if (isDetecting) return; // Skip if already detecting
    isDetecting = true;
    const detectBtn = document.getElementById('testDetectBtn');
    if (detectBtn) {
        detectBtn.disabled = true;
        detectBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Detecting...';
    }
    try {
        const res = await fetch('/api/capture-detect');
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'API error');
        updateDeteksiAPD(data);
    } catch (e) {
        // Tampilkan penyebab gagal agar tidak terlihat seperti data kosong
        updateDeteksiAPD({ error: e.message || 'Deteksi gagal' });
    } finally {
        isDetecting = false;
        if (detectBtn) {
            detectBtn.disabled = false;
            detectBtn.innerHTML = '<i class="bi bi-search"></i> Test Detection';
        }
    }
}

function updateDeteksiAPD(data) {
    console.log('updateDeteksiAPD: received data', data);
    // Update summary (prioritaskan detections_frame1 jika ada, fallback ke detections)
    let total = 0, missing = 0, alarm = 0, missingLabels = [];
    const missingItemsEl = document.getElementById('missingItems');

    if (data && data.error) {
        document.getElementById('totalDetect').textContent = 0;
        document.getElementById('noAPDCount').textContent = 0;
        document.getElementById('apdLengkapCount').textContent = 0;
        document.getElementById('alarmCount').textContent = 0;
        if (missingItemsEl) missingItemsEl.textContent = 'Deteksi gagal: kamera offline/tidak terhubung';

        const alarmStatusErr = document.getElementById('alarmStatus');
        if (alarmStatusErr) {
            alarmStatusErr.className = 'badge bg-warning mt-2';
            alarmStatusErr.textContent = 'KAMERA OFFLINE';
        }
        return;
    }

    const frame1Dets = Array.isArray(data && data.detections_frame1) ? data.detections_frame1 : [];
    const frame2Dets = Array.isArray(data && data.detections_frame2) ? data.detections_frame2 : [];
    const frame1Required = ['helm','rompi','masker'];
    const frame2Required = ['earmuff','sepatu'];

    const frame1Detected = new Set(frame1Dets.map(d => (d.label || '').toLowerCase()));
    const frame2Detected = new Set(frame2Dets.map(d => (d.label || '').toLowerCase()));
    const missingFrame1 = frame1Required.filter(l => !frame1Detected.has(l));
    const missingFrame2 = frame2Required.filter(l => !frame2Detected.has(l));
    missingLabels = [...missingFrame1, ...missingFrame2];
    missing = missingLabels.length;
    total = frame1Dets.length + frame2Dets.length;
    alarm = missing > 0 ? 1 : 0;

    const apdStatusBadges = document.getElementById('apdStatusBadges');
    if (apdStatusBadges) {
        apdStatusBadges.innerHTML = '';
        frame1Required.forEach(apd => {
            const span = document.createElement('span');
            if (frame1Detected.has(apd)) {
                span.className = 'badge bg-success';
                span.innerHTML = `<i class='bi bi-check-circle me-1'></i>Frame 1 ${apd.charAt(0).toUpperCase() + apd.slice(1)}`;
            } else {
                span.className = 'badge bg-danger';
                span.innerHTML = `<i class='bi bi-x-circle me-1'></i>Frame 1 ${apd.charAt(0).toUpperCase() + apd.slice(1)}`;
            }
            apdStatusBadges.appendChild(span);
        });
        frame2Required.forEach(apd => {
            const span = document.createElement('span');
            if (frame2Detected.has(apd)) {
                span.className = 'badge bg-success';
                span.innerHTML = `<i class='bi bi-check-circle me-1'></i>Frame 2 ${apd.charAt(0).toUpperCase() + apd.slice(1)}`;
            } else {
                span.className = 'badge bg-danger';
                span.innerHTML = `<i class='bi bi-x-circle me-1'></i>Frame 2 ${apd.charAt(0).toUpperCase() + apd.slice(1)}`;
            }
            apdStatusBadges.appendChild(span);
        });
    }

    // Prioritaskan nilai missing dari backend jika tersedia.
    if (data && data.summary && Array.isArray(data.summary.missing_labels)) {
        missingLabels = data.summary.missing_labels;
        missing = missingLabels.length;
        alarm = missing > 0 ? 1 : 0;
    }

    document.getElementById('totalDetect').textContent = total;
    document.getElementById('noAPDCount').textContent = missing;
    document.getElementById('apdLengkapCount').textContent = total - missing;
    document.getElementById('alarmCount').textContent = alarm;
    if (document.getElementById('detectedCountSmall')) document.getElementById('detectedCountSmall').textContent = total;
    if (document.getElementById('missingCountSmall')) document.getElementById('missingCountSmall').textContent = missing;
    if (missingItemsEl) missingItemsEl.textContent = missingLabels.length ? missingLabels.join(', ') : '-';
    // Status deteksi
    const alarmStatus = document.getElementById('alarmStatus');
    if (alarmStatus) {
        if (alarm) {
            alarmStatus.className = 'badge bg-danger mt-2';
            alarmStatus.textContent = 'ALARM';
        } else {
            alarmStatus.className = 'badge bg-success mt-2';
            alarmStatus.textContent = 'AMAN';
        }
    }
        // Update pie chart (if available)
        try {
            if (typeof window.updateAPDPieChart === 'function') {
                const lengkap = Number(document.getElementById('apdLengkapCount').textContent) || 0;
                const tanpa = Number(document.getElementById('noAPDCount').textContent) || 0;
                const al = Number(document.getElementById('alarmCount').textContent) || 0;
                window.updateAPDPieChart(lengkap, tanpa, al);
            }
        } catch (err) {
            console.warn('Failed to update APD pie chart', err);
        }
    // --- Tambahan: Panel Status YOLO ---
    const yoloModelName = document.getElementById('yoloModelName');
    if (yoloModelName) {
        yoloModelName.textContent = data && data.model ? data.model : '-';
    }
    const yoloClassList = document.getElementById('yoloClassList');
    if (yoloClassList) {
        yoloClassList.textContent = data && data.detected ? Object.keys(data.detected).join(', ') : '-';
    }
    const yoloWarning = document.getElementById('yoloWarning');
    if (yoloWarning) {
        yoloWarning.textContent = data && data.warning ? data.warning : '-';
    }
    // Debug confidences
    const debugList = document.getElementById('yoloDebugConfidences');
    if (debugList) {
        debugList.innerHTML = '';
        if (data && data.debug_confidences && data.debug_confidences.length) {
            data.debug_confidences.forEach(dc => {
                const li = document.createElement('li');
                li.textContent = `${dc.label}: ${(dc.confidence*100).toFixed(1)}%`;
                debugList.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.textContent = '-';
            debugList.appendChild(li);
        }
    }
    // Gambar bounding box di kedua frame
    // Pilih sumber video aktif untuk Frame 1
    const frame1Source = document.getElementById('frame1SourceSelect');
    let frame1ImgId = 'cameraStream';
    if (frame1Source && frame1Source.value === 'usbcam') {
        frame1ImgId = 'localWebcam';
    }
    drawDeteksiCanvas(
        'detectionOverlay1',
        frame1ImgId,
        data && data.detections_frame1 ? data.detections_frame1 : [],
        data && data.frame ? data.frame : null,
        missingLabels
    );
    drawDeteksiCanvas(
        'detectionOverlay2',
        'cameraStream2',
        data && data.detections_frame2 ? data.detections_frame2 : [],
        null,
        missingLabels
    );
}

function drawDeteksiCanvas(canvasId, imgId, detections, frameInfo = null, missingLabels = []) {
    const canvas = document.getElementById(canvasId);
    let img = document.getElementById(imgId);
    if (!canvas || !img) {
        console.log(`drawDeteksiCanvas: Missing canvas (${canvasId}) or img (${imgId})`);
        return;
    }

    const ctx = canvas.getContext('2d');
    if (!ctx) {
        console.log(`drawDeteksiCanvas: No 2d context for ${canvasId}`);
        return;
    }

    // If the source element is hidden or has zero size, try to fallback to other known elements (video/img)
    let renderedRect = img.getBoundingClientRect();
    const cs = window.getComputedStyle(img);
    if (renderedRect.width < 8 || renderedRect.height < 8 || cs.display === 'none' || img.offsetParent === null) {
        // Try fallback ids that commonly hold the stream
        const fallbackIds = ['localWebcam', 'localWebcam2', 'cameraStream', 'cameraStream2'];
        for (const fid of fallbackIds) {
            const fEl = document.getElementById(fid);
            if (!fEl) continue;
            const fr = fEl.getBoundingClientRect();
            const fcs = window.getComputedStyle(fEl);
            if (fr.width >= 8 && fr.height >= 8 && fcs.display !== 'none' && fEl.offsetParent !== null) {
                img = fEl;
                renderedRect = fr;
                console.log(`drawDeteksiCanvas: using fallback element ${fid} for canvas ${canvasId}`);
                break;
            }
        }
    }

    // Display size: prefer rendered box, fallback to element or parent container.
    const displayW = renderedRect.width || img.clientWidth || canvas.parentElement?.clientWidth || 640;
    const displayH = renderedRect.height || img.clientHeight || canvas.parentElement?.clientHeight || 360;

    canvas.width = displayW;
    canvas.height = displayH;
    canvas.style.width = `${displayW}px`;
    canvas.style.height = `${displayH}px`;

    // Source size for coordinate scaling.
    const streamW =
        img.naturalWidth ||
        img.videoWidth ||
        (frameInfo && frameInfo.width) ||
        displayW;
    const streamH =
        img.naturalHeight ||
        img.videoHeight ||
        (frameInfo && frameInfo.height) ||
        displayH;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    console.log(`drawDeteksiCanvas: ${canvasId}, detections:`, detections, `streamW: ${streamW}, streamH: ${streamH}, displayW: ${displayW}, displayH: ${displayH}`);

    if (!Array.isArray(detections) || detections.length === 0) {
        console.log(`drawDeteksiCanvas: No detections for ${canvasId}`);
        return;
    }

    // Gambar semua bbox
    detections.forEach((det, idx) => {
        const bbox = det && det.bbox ? det.bbox : null;
        if (!bbox) {
            console.log(`drawDeteksiCanvas: No bbox for detection ${idx} in ${canvasId}`);
            return;
        }

        // Support both xyxy and xywh styles with improved precision
        const x1 = Number(bbox.x1 ?? bbox.x ?? 0);
        const y1 = Number(bbox.y1 ?? bbox.y ?? 0);
        const x2 = Number(bbox.x2 ?? (bbox.x != null && bbox.width != null ? (bbox.x + bbox.width) : x1));
        const y2 = Number(bbox.y2 ?? (bbox.y != null && bbox.height != null ? (bbox.y + bbox.height) : y1));
        if (!Number.isFinite(x1) || !Number.isFinite(y1) || !Number.isFinite(x2) || !Number.isFinite(y2)) {
            console.log(`drawDeteksiCanvas: Invalid bbox coords for detection ${idx}:`, bbox);
            return;
        }

        // Calculate scaling to match the rendered object-fit mode of the source element.
        const objectFit = window.getComputedStyle(img).objectFit || 'contain';
        const scaleX = canvas.width / streamW;
        const scaleY = canvas.height / streamH;
        const isCoverFit = objectFit === 'cover';
        const scale = isCoverFit ? Math.max(scaleX, scaleY) : Math.min(scaleX, scaleY);

        // For cover, the source is cropped; for contain, it is letterboxed.
        const offsetX = (canvas.width - streamW * scale) / 2;
        const offsetY = (canvas.height - streamH * scale) / 2;

        // Keep sub-pixel precision for a tighter box alignment.
        const x = (x1 * scale) + offsetX;
        const y = (y1 * scale) + offsetY;
        const w = (x2 - x1) * scale;
        const h = (y2 - y1) * scale;
        
        if (w <= 0 || h <= 0) {
            console.log(`drawDeteksiCanvas: Invalid scaled bbox for detection ${idx}: x=${x}, y=${y}, w=${w}, h=${h}`);
            return;
        }

        console.log(`drawDeteksiCanvas: Precise bbox ${idx} in ${canvasId}: x=${x.toFixed(2)}, y=${y.toFixed(2)}, w=${w.toFixed(2)}, h=${h.toFixed(2)}, scale=${scale.toFixed(4)}, fit=${objectFit}`);

        // Draw bounding box with improved precision
        ctx.save();
        // Set color: GREEN if APD is missing or complete (user requested)
        const isMissingAPD = missingLabels && missingLabels.length > 0;
        ctx.strokeStyle = isMissingAPD ? '#22c55e' : '#22c55e';
        // Box line style: thicker solid red for missing, dashed green for OK
        if (isMissingAPD) {
            ctx.setLineDash([]);
            ctx.lineWidth = 4; // thicker solid
        } else {
            ctx.setLineDash([8, 4]); // dashed: 8px dash, 4px gap
            ctx.lineWidth = 3;
        }
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeRect(x, y, w, h);
        
        // Draw corner markers for better precision indication
        const cornerSize = 8;
        ctx.lineWidth = 2;
        // Top-left corner
        ctx.beginPath();
        ctx.moveTo(x, y + cornerSize);
        ctx.lineTo(x, y);
        ctx.lineTo(x + cornerSize, y);
        ctx.stroke();
        // Top-right corner
        ctx.beginPath();
        ctx.moveTo(x + w - cornerSize, y);
        ctx.lineTo(x + w, y);
        ctx.lineTo(x + w, y + cornerSize);
        ctx.stroke();
        // Bottom-left corner
        ctx.beginPath();
        ctx.moveTo(x, y + h - cornerSize);
        ctx.lineTo(x, y + h);
        ctx.lineTo(x + cornerSize, y + h);
        ctx.stroke();
        // Bottom-right corner
        ctx.beginPath();
        ctx.moveTo(x + w - cornerSize, y + h);
        ctx.lineTo(x + w, y + h);
        ctx.lineTo(x + w, y + h - cornerSize);
        ctx.stroke();
        
        // Reset dash so subsequent drawings are not affected
        ctx.setLineDash([]);
        ctx.restore();
        // Label with improved precision
        ctx.save();
        ctx.font = 'bold 12px monospace'; // More precise font
        const conf = Number(det.confidence ?? det.conf ?? 0);
        const label = `${det.label || det.class || 'obj'} ${(conf * 100).toFixed(1)}%`;
        const textMetrics = ctx.measureText(label);
        const textWidth = textMetrics.width;
        const textHeight = 16;
        
        // Position label above the box with better spacing
        const labelX = Math.max(0, Math.min(x, canvas.width - textWidth - 8));
        const labelY = Math.max(textHeight, y - 4);
        
        // Draw background with rounded corners (fallback for older browsers)
        ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
        const padding = 4;
        if (ctx.roundRect) {
            ctx.beginPath();
            ctx.roundRect(labelX - padding, labelY - textHeight + 2, textWidth + padding * 2, textHeight, 3);
            ctx.fill();
        } else {
            // Fallback for browsers without roundRect
            ctx.fillRect(labelX - padding, labelY - textHeight + 2, textWidth + padding * 2, textHeight);
        }
        
        // Draw text with color matching bounding box (both green per request)
        ctx.fillStyle = isMissingAPD ? '#22c55e' : '#22c55e';
        ctx.fillText(label, labelX, labelY);
        ctx.restore();
    });
}

// Jalankan fetch deteksi APD setiap 3 detik
let webcamDetectInterval = null;
let isWebcamDetecting = false;
function startWebcamDetection1() {
    if (webcamDetectInterval) clearInterval(webcamDetectInterval);
    webcamDetectInterval = setInterval(async () => {
        if (isWebcamDetecting) return;
        const video = document.getElementById('localWebcam');
        if (!video || video.style.display === 'none' || !video.srcObject) return;
        isWebcamDetecting = true;
        // Capture frame dari webcam
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const dataURL = canvas.toDataURL('image/jpeg');
        try {
            const formData = new FormData();
            const blob = await (await fetch(dataURL)).blob();
            formData.append('image', blob, 'webcam.jpg');
            const res = await fetch('/api/capture-detect', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });
            if (!res.ok) throw new Error('Gagal deteksi');
            const result = await res.json();
            // Calculate missing labels for color indication
            let missingLabels = [];
            if (result && Array.isArray(result.detections_frame1) && result.detections_frame1.length > 0) {
                const required = ['helm','rompi','sepatu','masker','earmuff'];
                const detected = new Set(result.detections_frame1.map(d => (d.label || '').toLowerCase()));
                missingLabels = required.filter(l => !detected.has(l));
            }
            // Render hasil ke overlay1
            drawDeteksiCanvas('detectionOverlay1', 'localWebcam', result && result.detections_frame1 ? result.detections_frame1 : [], null, missingLabels);
            updateDeteksiAPD(result);
        } catch (e) {
            // Optional: tampilkan error
        } finally {
            isWebcamDetecting = false;
        }
    }, 3000);
}

document.addEventListener('DOMContentLoaded', function() {
    fetchDeteksiAPD();
    let fetchInterval = setInterval(fetchDeteksiAPD, 3000);

    // Deteksi otomatis untuk webcam USB Frame 1
    const frame1Source = document.getElementById('frame1SourceSelect');
    if (frame1Source) {
        frame1Source.addEventListener('change', function() {
            if (frame1Source.value === 'usbcam') {
                if (fetchInterval) clearInterval(fetchInterval);
                startWebcamDetection1();
            } else {
                if (webcamDetectInterval) clearInterval(webcamDetectInterval);
                fetchDeteksiAPD();
                fetchInterval = setInterval(fetchDeteksiAPD, 3000);
            }
        });
        // Mulai jika default USB
        if (frame1Source.value === 'usbcam') {
            if (fetchInterval) clearInterval(fetchInterval);
            startWebcamDetection1();
        }
    }
});
// Sinkronisasi ukuran canvas dengan video/stream
function resizeOverlayToStream() {
    const img = document.getElementById('cameraStream');
    const canvas = document.getElementById('detectionOverlay1');
    if (!img || !canvas) return;
    // Gunakan ukuran tampilan (bukan naturalWidth)
    canvas.width = img.clientWidth;
    canvas.height = img.clientHeight;
    canvas.style.width = img.clientWidth + 'px';
    canvas.style.height = img.clientHeight + 'px';
    canvas.style.left = img.offsetLeft + 'px';
    canvas.style.top = img.offsetTop + 'px';
}
window.addEventListener('resize', resizeOverlayToStream);
document.addEventListener('DOMContentLoaded', () => {
    const img = document.getElementById('cameraStream');
    if (img) {
        img.addEventListener('load', resizeOverlayToStream);
        resizeOverlayToStream();
    }
    // Also attach to video elements for webcam sources
    const video1 = document.getElementById('localWebcam');
    if (video1) {
        video1.addEventListener('loadedmetadata', resizeOverlayToStream);
        video1.addEventListener('play', resizeOverlayToStream);
    }
    const video2 = document.getElementById('localWebcam2');
    if (video2) {
        video2.addEventListener('loadedmetadata', resizeOverlayToStream);
        video2.addEventListener('play', resizeOverlayToStream);
    }
});
</script>

                    <div id="streamStatus" class="position-absolute top-0 end-0 m-3 text-end">
                        <span class="badge bg-success" id="statusOnline" style="display: none;">
                            <i class="bi bi-circle-fill me-1"></i>Online
                        </span>
                        <span class="badge bg-danger" id="statusOffline" style="display: none;">
                            <i class="bi bi-circle-fill me-1"></i>Offline
                        </span>
                    </div>
                </div>
                <!-- card-footer removed: Deteksi & Missing section deleted as requested -->
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-dark text-white h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Frame 2</h5>
                        <small class="text-white">Earmuff, Sepatu</small>
                    </div>
                    <span class="badge bg-secondary">Stream 2</span>
                </div>
                <div class="card-body p-0 position-relative" style="min-height: 200px;">
                    <!-- Video webcam (USB/local) Frame 2 -->
                    <video id="localWebcam2"
                        width="100%"
                        height="100%"
                        autoplay
                        playsinline
                        muted
                        style="background:#222;object-fit:cover;position:absolute;top:0;left:0;width:100%;height:100%;z-index:2;border-radius:8px;display:none;">
                    </video>
                    <!-- Tombol capture frame untuk deteksi APD YOLOv8 -->
                    <script>
                    // Capture frame dari webcam2 dan kirim ke backend
                    document.addEventListener('DOMContentLoaded', function() {
                        const btn = document.getElementById('captureAPDFrame2');
                        const video = document.getElementById('localWebcam2');
                        if (!btn || !video) return;
                        btn.addEventListener('click', async function() {
                            if (!video || video.style.display === 'none') {
                                alert('Webcam belum aktif!');
                                return;
                            }
                            // Buat canvas sementara
                            const canvas = document.createElement('canvas');
                            canvas.width = video.videoWidth || 640;
                            canvas.height = video.videoHeight || 480;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                            // Konversi ke dataURL base64
                            const dataURL = canvas.toDataURL('image/jpeg');
                            // Kirim ke backend
                            btn.disabled = true;
                            btn.textContent = 'Mendeteksi...';
                            try {
                                // Kirim sebagai FormData ke /api/capture-detect
                                const formData = new FormData();
                                const blob = await (await fetch(dataURL)).blob();
                                formData.append('image', blob, 'webcam.jpg');
                                const res = await fetch('/api/capture-detect', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    },
                                    body: formData
                                });
                                if (!res.ok) throw new Error('Gagal deteksi');
                                const result = await res.json();
                                // Calculate missing labels for color indication
                                let missingLabels = [];
                                if (result && Array.isArray(result.detections_frame2) && result.detections_frame2.length > 0) {
                                    const required = ['earmuff','sepatu'];
                                    const detected = new Set(result.detections_frame2.map(d => (d.label || '').toLowerCase()));
                                    missingLabels = required.filter(l => !detected.has(l));
                                }
                                // Otomatis gambar bbox ke overlay2 (menggunakan detections_frame2)
                                drawDeteksiCanvas('detectionOverlay2', 'localWebcam2', result && result.detections_frame2 ? result.detections_frame2 : [], null, missingLabels);
                            } catch (e) {
                                alert('Gagal deteksi: ' + e.message);
                            }
                            btn.disabled = false;
                            btn.textContent = 'Deteksi APD (Frame 2)';
                        });
                    });
                    </script>
                    <!-- Stream ESP32-CAM (MJPEG) Frame 2 -->
                    <img id="cameraStream2"
                        style="background:#222;object-fit:cover;position:absolute;top:0;left:0;width:100%;height:100%;z-index:2;border-radius:8px;display:none;"
                        alt="ESP32-CAM Stream 2" />
                    <!-- Error message for webcam 2 -->
                    <div id="webcamError2" class="alert alert-danger text-center mt-2" style="display:none;position:absolute;top:10px;left:10px;z-index:10;width:90%;"></div>
                                <canvas id="detectionOverlay2"
                                    class="position-absolute top-0 start-0"
                                    style="pointer-events: none; z-index: 10;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-dark text-white h-100">
                <div class="card-header">
                    <h5 class="mb-0">States Deteksi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Deteksi 2 Frame</strong>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <span id="frame1Status" class="badge bg-secondary"><i class="bi bi-circle me-1"></i>Frame 1: <span>Checking...</span></span>
                            <span id="frame2Status" class="badge bg-secondary"><i class="bi bi-circle me-1"></i>Frame 2: <span>Checking...</span></span>
                        </div>
                        <small id="deteksiInfo" class="text-white-50 d-block mt-2">Memproses stream...</small>
                    </div>
                    <div class="mb-3">
                        <small class="text-white">URL/IP ESP32-CAM Frame 1</small>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" id="esp32Frame1Input" class="form-control form-control-sm bg-dark text-white border-secondary flex-grow-1" value="http://10.104.214.54:81/stream" placeholder="Contoh: http://192.168.1.10:81/stream">
                            <button type="button" class="btn btn-outline-light btn-sm" onclick="refreshStream(1)"><i class="bi bi-arrow-clockwise"></i></button>
                            <button type="button" id="saveEsp32Frame1Btn" class="btn btn-success btn-sm" onclick="saveEsp32Url(1)"><i class="bi bi-save"></i></button>
                        </div>
                        <div class="mt-1"><small id="esp32Frame1SaveStatus" class="text-white-50 small">Tekan simpan untuk menyimpan URL permanen.</small></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-white">URL/IP ESP32-CAM Frame 2</small>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" id="esp32Frame2Input" class="form-control form-control-sm bg-dark text-white border-secondary flex-grow-1" value="http://10.104.214.54:81/stream" placeholder="Contoh: http://192.168.1.11:81/stream">
                            <button type="button" class="btn btn-outline-light btn-sm" onclick="refreshStream(2)"><i class="bi bi-arrow-clockwise"></i></button>
                            <button type="button" id="saveEsp32Frame2Btn" class="btn btn-success btn-sm" onclick="saveEsp32Url(2)"><i class="bi bi-save"></i></button>
                        </div>
                        <div class="mt-1"><small id="esp32Frame2SaveStatus" class="text-white-50 small">Tekan simpan untuk menyimpan URL permanen.</small></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-white">Pilih Sumber Video Frame 1</small>
                        <select id="frame1SourceSelect" class="form-select form-select-sm bg-dark text-white border-secondary mb-1">
                            <option value="esp32">ESP32-CAM</option>
                            <option value="usbcam">Webcam (USB)</option>
                        </select>
                        <span id="frame1SourceInfo" class="text-white-50 small"></span>
                    </div>
                    <div class="mb-3">
                        <small class="text-white">Pilih Sumber Video Frame 2</small>
                        <select id="frame2SourceSelect" class="form-select form-select-sm bg-dark text-white border-secondary mb-1">
                            <option value="esp32">ESP32-CAM</option>
                            <option value="usbcam">Webcam (USB)</option>
                        </select>
                        <span id="frame2SourceInfo" class="text-white-50 small"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Status Deteksi:</strong>
                        <div id="alarmStatus" class="badge bg-secondary mt-2">Monitoring</div>
                    </div>
                    <div class="mb-3">
                        <strong>Status APD:</strong>
                        <div id="apdStatusBadges" class="d-flex flex-wrap gap-2 mt-2"></div>
                        <strong class="mt-2 d-block">Missing Items:</strong>
                        <div id="missingItems" class="text-white">-</div>
                    </div>
                    <div class="mb-3">
                        <span class="badge bg-success">Buzzer: ACTIVE</span>
                    </div>
                </div>
            </div>





<script>
// --- Webcam/ESP32 Show/Hide Logic ---
let webcamStream1 = null;
let webcamStream2 = null;

function startWebcam1() {
    const video = document.getElementById('localWebcam');
    const errorDiv = document.getElementById('webcamError');
    if (!video) return;
    if (webcamStream1) {
        video.srcObject = webcamStream1;
        video.style.display = 'block';
        if (errorDiv) errorDiv.style.display = 'none';
        return;
    }
    navigator.mediaDevices.getUserMedia({ video: true, audio: false })
        .then(stream => {
            webcamStream1 = stream;
            video.srcObject = stream;
            video.style.display = 'block';
            if (errorDiv) errorDiv.style.display = 'none';
        })
        .catch(err => {
            if (errorDiv) {
                errorDiv.textContent = 'Tidak dapat mengakses webcam: ' + err.name;
                errorDiv.style.display = 'block';
            }
        });
}
function startWebcam2() {
    const video = document.getElementById('localWebcam2');
    const errorDiv = document.getElementById('webcamError2');
    if (!video) return;
    if (webcamStream2) {
        video.srcObject = webcamStream2;
        video.style.display = 'block';
        if (errorDiv) errorDiv.style.display = 'none';
        return;
    }
    navigator.mediaDevices.getUserMedia({ video: true, audio: false })
        .then(stream => {
            webcamStream2 = stream;
            video.srcObject = stream;
            video.style.display = 'block';
            if (errorDiv) errorDiv.style.display = 'none';
        })
        .catch(err => {
            if (errorDiv) {
                errorDiv.textContent = 'Tidak dapat mengakses webcam: ' + err.name;
                errorDiv.style.display = 'block';
            }
        });
}

function parseEsp32StreamUrl(inputValue) {
    try {
        const parsed = new URL(inputValue);
        return {
            ip: parsed.hostname,
            port: parsed.port ? parseInt(parsed.port, 10) : (parsed.protocol === 'https:' ? 443 : 80),
        };
    } catch (e) {
        return null;
    }
}

async function syncCameraSetting(frame, inputId) {
    const input = document.getElementById(inputId);
    if (!input || !input.value) return false;

    const camera = parseEsp32StreamUrl(input.value.trim());
    if (!camera || !camera.ip || !Number.isFinite(camera.port)) return false;

    try {
        const response = await fetch('/api/change-camera-ip', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                frame,
                ip: camera.ip,
                port: camera.port,
            }),
        });

        return response.ok;
    } catch (error) {
        console.warn('Failed to sync camera setting:', error);
        return false;
    }
}

async function syncActiveCameraSetting(frame) {
    if (frame === 1) {
        return syncCameraSetting('frame1', 'esp32Frame1Input');
    }

    if (frame === 2) {
        return syncCameraSetting('frame2', 'esp32Frame2Input');
    }

    return false;
}
function updateFrame1Source() {
    const frame1Source = document.getElementById('frame1SourceSelect');
    const video = document.getElementById('localWebcam');
    const cam = document.getElementById('cameraStream');
    const loading = document.getElementById('streamLoading');
    if (frame1Source.value === 'esp32') {
        if (video) video.style.display = 'none';
        if (loading) loading.style.display = 'flex';
        if (cam) {
            cam.style.display = 'block';
            cam.onload = () => {
                if (loading) loading.style.display = 'none';
            };
            cam.onerror = () => {
                if (loading) loading.style.display = 'none';
            };
            // Load latest photo dari API endpoint (snapshot-based, bukan MJPEG stream)
            // Refresh setiap 8 detik dengan cache-bust parameter
            // Avoid creating multiple intervals: store on element
            if (!cam._refreshInterval) {
                cam._refreshInterval = setInterval(() => {
                    cam.src = `/api/latest-photo?frame=frame1&_=${Date.now()}`;
                }, 8000); // 8s default to reduce server load
            }
            // Load pertama kali
            cam.src = `/api/latest-photo?frame=frame1&_=${Date.now()}`;
            syncActiveCameraSetting(1);
        }
    } else {
        if (cam) cam.style.display = 'none';
        if (loading) loading.style.display = 'none';
        if (video) {
            video.style.display = 'block';
            startWebcam1();
        }
    }
}
function updateFrame2Source() {
    const frame2Source = document.getElementById('frame2SourceSelect');
    const video = document.getElementById('localWebcam2');
    const cam = document.getElementById('cameraStream2');
    if (frame2Source.value === 'esp32') {
        if (video) video.style.display = 'none';
        if (cam) {
            cam.style.display = 'block';
            // Load latest photo dari API endpoint (snapshot-based, bukan MJPEG stream)
            if (!cam._refreshInterval) {
                cam._refreshInterval = setInterval(() => {
                    cam.src = `/api/latest-photo?frame=frame2&_=${Date.now()}`;
                }, 8000);
            }
            cam.src = `/api/latest-photo?frame=frame2&_=${Date.now()}`;
            syncActiveCameraSetting(2);
        }
    } else {
        if (cam) cam.style.display = 'none';
        if (video) {
            video.style.display = 'block';
            startWebcam2();
        }
    }
}
// Update status badge dan info sumber video
function updateFrameStatus() {
    // Frame 1
    const frame1Status = document.getElementById('frame1Status');
    const frame1Source = document.getElementById('frame1SourceSelect');
    const frame1SourceInfo = document.getElementById('frame1SourceInfo');
    const cam1 = document.getElementById('cameraStream');
    const vid1 = document.getElementById('localWebcam');
    if (frame1Source.value === 'esp32') {
        frame1SourceInfo.textContent = 'Sumber: ESP32-CAM';
        if (cam1 && cam1.style.display !== 'none') {
            frame1Status.className = 'badge bg-success';
            frame1Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 1: Online';
        } else {
            frame1Status.className = 'badge bg-danger';
            frame1Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 1: Offline';
        }
    } else {
        frame1SourceInfo.textContent = 'Sumber: Webcam USB';
        if (vid1 && vid1.style.display !== 'none') {
            frame1Status.className = 'badge bg-success';
            frame1Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 1: Online';
        } else {
            frame1Status.className = 'badge bg-danger';
            frame1Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 1: Offline';
        }
    }
    // Frame 2
    const frame2Status = document.getElementById('frame2Status');
    const frame2Source = document.getElementById('frame2SourceSelect');
    const frame2SourceInfo = document.getElementById('frame2SourceInfo');
    const cam2 = document.getElementById('cameraStream2');
    const vid2 = document.getElementById('localWebcam2');
    if (frame2Source.value === 'esp32') {
        frame2SourceInfo.textContent = 'Sumber: ESP32-CAM';
        if (cam2 && cam2.style.display !== 'none') {
            frame2Status.className = 'badge bg-success';
            frame2Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 2: Online';
        } else {
            frame2Status.className = 'badge bg-danger';
            frame2Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 2: Offline';
        }
    } else {
        frame2SourceInfo.textContent = 'Sumber: Webcam USB';
        if (vid2 && vid2.style.display !== 'none') {
            frame2Status.className = 'badge bg-success';
            frame2Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 2: Online';
        } else {
            frame2Status.className = 'badge bg-danger';
            frame2Status.innerHTML = '<i class="bi bi-circle-fill me-1"></i>Frame 2: Offline';
        }
    }
    // Info deteksi
    const deteksiInfo = document.getElementById('deteksiInfo');
    if (frame1Status.classList.contains('bg-success') && frame2Status.classList.contains('bg-success')) {
        deteksiInfo.textContent = 'Deteksi 2 frame aktif';
    } else if (frame1Status.classList.contains('bg-success')) {
        deteksiInfo.textContent = 'Memproses stream pertama, menunggu frame kedua.';
    } else {
        deteksiInfo.textContent = 'Menunggu stream aktif...';
    }
}
// Event listener untuk update status dan sumber video
document.addEventListener('DOMContentLoaded', function() {
    updateFrame1Source();
    updateFrame2Source();
    updateFrameStatus();
    document.getElementById('frame1SourceSelect').addEventListener('change', function() {
        updateFrame1Source();
        updateFrameStatus();
    });
    document.getElementById('frame2SourceSelect').addEventListener('change', function() {
        updateFrame2Source();
        updateFrameStatus();
    });
    setInterval(updateFrameStatus, 1000); // update status tiap 1 detik
});
async function saveEsp32Url(frame) {
    const btn = document.getElementById(frame === 1 ? 'saveEsp32Frame1Btn' : 'saveEsp32Frame2Btn');
    const statusEl = document.getElementById(frame === 1 ? 'esp32Frame1SaveStatus' : 'esp32Frame2SaveStatus');
    if (btn) btn.disabled = true;
    if (statusEl) {
        statusEl.textContent = 'Menyimpan konfigurasi...';
        statusEl.className = 'text-warning small';
    }

    const saved = await syncActiveCameraSetting(frame);
    if (statusEl) {
        if (saved) {
            statusEl.textContent = 'URL berhasil disimpan.';
            statusEl.className = 'text-success small';
        } else {
            statusEl.textContent = 'Gagal menyimpan URL. Periksa format dan coba lagi.';
            statusEl.className = 'text-danger small';
        }
    }

    if (saved) {
        if (frame === 1) {
            updateFrame1Source();
        } else {
            updateFrame2Source();
        }
        updateFrameStatus();
    }

    if (btn) btn.disabled = false;
    setTimeout(() => {
        if (statusEl) {
            statusEl.textContent = 'Tekan simpan untuk menyimpan URL permanen.';
            statusEl.className = 'text-white-50 small';
        }
    }, 4000);
}

function refreshStream(frame) {
    if (frame === 1) {
        syncActiveCameraSetting(1);
        updateFrame1Source();
    } else if (frame === 2) {
        syncActiveCameraSetting(2);
        updateFrame2Source();
    }
    updateFrameStatus();
}
</script>
@endsection

@section('scripts')
<!-- Grafik Statistik APD -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="card bg-dark text-white h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Grafik Deteksi APD (Line)</h5>
                </div>
                <div class="card-body">
                    <canvas id="lineChartAPD" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="card bg-dark text-white h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Distribusi APD (Pie)</h5>
                </div>
                <div class="card-body">
                    <canvas id="pieChartAPD" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>
    @parent
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Dummy data, ganti dengan data backend jika sudah tersedia
    const apdLineLabels = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
    // Contoh data mingguan
    const apdTidakLengkapData = [2, 3, 1, 4, 2, 1, 3];
    const apdLengkapData = [10, 16, 6, 11, 8, 7, 11];
    const apdPieLabels = ["APD Lengkap", "Tanpa APD", "Alarm"];
    const apdPieData = [10, 3, 2];

    // Line Chart
    const ctxLine = document.getElementById('lineChartAPD').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: apdLineLabels,
            datasets: [
                {
                    label: 'Tidak Lengkap APD',
                    data: apdTidakLengkapData,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,0.15)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Memakai APD',
                    data: apdLengkapData,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.15)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: 'white' } }
            },
            scales: {
                x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                y: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } }
            }
        }
    });

    // Pie Chart (interactive)
    const ctxPie = document.getElementById('pieChartAPD').getContext('2d');
    let pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: apdPieLabels,
            datasets: [{
                data: apdPieData,
                backgroundColor: [
                    'rgba(34,197,94,0.8)', // APD Lengkap
                    'rgba(239,68,68,0.8)', // Tanpa APD
                    'rgba(251,191,36,0.8)' // Alarm
                ],
                borderColor: [
                    'rgba(34,197,94,1)',
                    'rgba(239,68,68,1)',
                    'rgba(251,191,36,1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: 'white' } }
            }
        }
    });

    // Safe updater to allow updateDeteksiAPD to call even before chart is initialized
    window.updateAPDPieChart = function(apdLengkapCount, noAPDCount, alarmCount) {
        try {
            if (typeof pieChart !== 'undefined' && pieChart) {
                pieChart.data.datasets[0].data = [apdLengkapCount, noAPDCount, alarmCount];
                pieChart.update();
            } else {
                // store pending values
                window._pendingAPDPie = [apdLengkapCount, noAPDCount, alarmCount];
            }
        } catch (err) {
            console.warn('updateAPDPieChart error', err);
        }
    };

    // If any pending values were set before chart init, apply them now
    if (window._pendingAPDPie && Array.isArray(window._pendingAPDPie)) {
        const p = window._pendingAPDPie;
        window.updateAPDPieChart(p[0], p[1], p[2]);
        window._pendingAPDPie = null;
    }
    </script>
@endsection