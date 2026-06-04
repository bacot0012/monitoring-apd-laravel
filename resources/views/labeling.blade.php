@extends('layout')

@section('title', 'Anotasi APD - LabelImg Web')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    body { background: linear-gradient(135deg, #0d1117 0%, #161b22 100%); min-height: 100vh; color: white; }
    
    .sidebar {
        width: 260px; position: fixed; top: 0; left: 0; height: 100vh;
        background: rgba(255,255,255,0.04);
        border-right: 1px solid rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        z-index: 100; overflow-y: auto;
    }
    .sidebar-logo { padding: 24px 20px 16px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .sidebar-logo img { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; }
    .sidebar-logo .brand { font-size: 14px; font-weight: 700; color: #fff; }
    .sidebar-logo .sub { font-size: 11px; color: rgba(255,255,255,0.4); }
    .nav-section { padding: 16px 12px 8px; font-size: 10px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1.2px; color: rgba(255,255,255,0.3); }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 16px;
        border-radius: 10px; color: rgba(255,255,255,0.6); text-decoration: none;
        font-size: 13.5px; font-weight: 500; margin: 2px 8px;
        transition: all 0.2s ease; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
    .nav-item.active { background: rgba(0,150,255,0.15); color: #60b4ff;
        border: 1px solid rgba(0,150,255,0.2); }
    .nav-item i { font-size: 16px; width: 20px; text-align: center; }
    
    .main-content {
        margin-left: 0;
        width: 100%;
        min-height: 100vh;
        padding: 24px clamp(16px, 3vw, 36px) 24px 0;
    }

    @media (min-width: 1600px) {
        .main-content {
            padding-right: clamp(36px, 6vw, 96px);
        }
    }

    @media (max-width: 992px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
            border-right: none;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .main-content {
            margin-left: 0;
            width: 100%;
            padding: 16px 16px 16px 0;
        }
    }
    
    .toolbar {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }
    
    .class-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .class-btn.orang { background: rgba(251,191,36,0.2); color: #fbbf24; }
    .class-btn.orang.active { border-color: #fbbf24; background: rgba(251,191,36,0.4); }
    
    .class-btn.helm { background: rgba(239,68,68,0.2); color: #ef4444; }
    .class-btn.helm.active { border-color: #ef4444; background: rgba(239,68,68,0.4); }
    
    .class-btn.rompi { background: rgba(59,130,246,0.2); color: #3b82f6; }
    .class-btn.rompi.active { border-color: #3b82f6; background: rgba(59,130,246,0.4); }
    
    .class-btn.sepatu { background: rgba(34,197,94,0.2); color: #22c55e; }
    .class-btn.sepatu.active { border-color: #22c55e; background: rgba(34,197,94,0.4); }
    
    .class-btn.earmuff { background: rgba(168,85,247,0.2); color: #a855f7; }
    .class-btn.earmuff.active { border-color: #a855f7; background: rgba(168,85,247,0.4); }
    
    .class-btn.masker { background: rgba(249,115,22,0.2); color: #f97316; }
    .class-btn.masker.active { border-color: #f97316; background: rgba(249,115,22,0.4); }
    
    .canvas-container {
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        width: 100%;
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .canvas-container canvas {
        max-width: 100%;
        max-height: 600px;
        cursor: crosshair;
    }
    
    .image-list {
        background: rgba(255,255,255,0.05);
        border-radius: 12px;
        padding: 16px;
        max-height: 600px;
        overflow-y: auto;
    }
    
    .image-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .filter-tabs {
        display: flex;
        gap: 4px;
        background: rgba(0,0,0,0.2);
        padding: 3px;
        border-radius: 8px;
    }
    
    .filter-tab {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        color: rgba(255,255,255,0.6);
        border: none;
        background: transparent;
    }
    
    .filter-tab:hover {
        color: #fff;
    }
    
    .filter-tab.active {
        background: rgba(0,150,255,0.3);
        color: #60b4ff;
    }
    
    .filter-tab .count {
        background: rgba(255,255,255,0.1);
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 10px;
        margin-left: 4px;
    }
    
    .image-stats {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .image-stats .stat {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
    }
    
    .image-stats .stat-labeled {
        color: #22c55e;
    }
    
    .image-stats .stat-unlabeled {
        color: #f97316;
    }
    
    .image-item {
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        margin-bottom: 4px;
        font-size: 12px;
        transition: all 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .image-item:hover { background: rgba(255,255,255,0.1); }
    .image-item.active { background: rgba(0,150,255,0.2); color: #60b4ff; }
    .image-item.annotated { border-left: 3px solid #22c55e; }
    
    .image-item-name {
        flex: 1;
        cursor: pointer;
    }
    
    .image-item-delete {
        display: none;
        background: rgba(239,68,68,0.2);
        color: #ef4444;
        border: 1px solid rgba(239,68,68,0.3);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.2s;
        margin-left: 8px;
    }
    
    .image-item:hover .image-item-delete {
        display: inline-block;
    }
    
    .image-item-delete:hover {
        background: rgba(239,68,68,0.4);
        color: #ff5555;
    }
    
    .label-preview {
        display: flex;
        gap: 4px;
        margin-top: 4px;
    }
    
    .label-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    
    .shortcut-hint {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
        background: rgba(0,0,0,0.3);
        padding: 2px 6px;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }
</style>
@endsection

@section('content')
<!-- MAIN CONTENT -->
<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 style="font-weight: 700;"><i class="bi bi-pencil-square me-2" style="color:#60b4ff;"></i>Anotasi Dataset APD</h4>
            <p style="font-size:13px;color:rgba(255,255,255,0.5);">Gambar bounding box pada item APD yang terlihat (helm, rompi, sepatu, masker, earmuff) dan posisi pekerja</p>
            <div style="font-size:11px;color:rgba(255,255,255,0.4);background:rgba(0,0,0,0.3);padding:8px 12px;border-radius:8px;display:inline-block;margin-top:8px;">
                <i class="bi bi-folder2 me-1"></i>Path Dataset: <code style="color:#22c55e;">yolo-server/dataset/images/train</code>
            </div>
        </div>
        <div class="d-flex gap-2">
            <!-- Upload Button -->
            <button class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal" style="background:rgba(34,197,94,0.2);color:#22c55e;border:1px solid rgba(34,197,94,0.3);">
                <i class="bi bi-upload me-1"></i>Upload Foto
            </button>
            <button class="btn btn-sm" onclick="prevImage()" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">
                <i class="bi bi-chevron-left"></i> Sebelumnya
            </button>
            <button class="btn btn-sm" onclick="nextImage()" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">
                Berikutnya <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background:#1a1f2e;border:1px solid rgba(255,255,255,0.1);">
                <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                    <h5 class="modal-title" id="uploadModalLabel" style="color:white;"><i class="bi bi-upload me-2"></i>Upload Foto Dataset</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="folderSelect" class="form-label" style="color:rgba(255,255,255,0.7);">Pilih Folder:</label>
                            <select class="form-select" id="folderSelect" name="folder" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.2);color:white;">
                                <option value="train">Train</option>
                                <option value="val">Valid (val)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="imageInput" class="form-label" style="color:rgba(255,255,255,0.7);">Pilih Foto (Multiple):</label>
                            <input type="file" class="form-control" id="imageInput" name="images[]" accept="image/*" multiple style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.2);color:white;">
                        </div>
                        <div id="uploadPreview" class="d-flex flex-wrap gap-2"></div>
                        <div id="uploadProgress" class="progress mt-3" style="display:none;height:8px;">
                            <div class="progress-bar" role="progressbar" style="width:0%;background:#22c55e;"></div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.1);">
                        <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">Batal</button>
                        <button type="submit" class="btn btn-sm" style="background:rgba(34,197,94,0.2);color:#22c55e;border:1px solid rgba(34,197,94,0.3);">
                            <i class="bi bi-cloud-upload me-1"></i>Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Capture Modal -->
    <div class="modal fade" id="captureModal" tabindex="-1" aria-labelledby="captureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background:#1a1f2e;border:1px solid rgba(255,255,255,0.1);">
                <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                    <h5 class="modal-title" id="captureModalLabel" style="color:white;">
                        <i class="bi bi-camera me-2"></i>Preview Capture
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="capturePreviewImg" src="" alt="Capture" style="max-width: 100%; max-height: 400px; border-radius: 8px;">
                    <div class="mt-3">
                        <input type="text" id="captureFilename" class="form-control" placeholder="Nama file (auto-generated jika kosong)" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.2);color:white;">
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.1);">
                    <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">Batal</button>
                    <button type="button" class="btn btn-sm" onclick="retakeCaptureImage()" style="background:rgba(249,115,22,0.2);color:#f97316;border:1px solid rgba(249,115,22,0.3);">
                        <i class="bi bi-arrow-repeat me-1"></i>Ambil Ulang
                    </button>
                    <button type="button" class="btn btn-sm" onclick="saveCaptureImage()" style="background:rgba(34,197,94,0.2);color:#22c55e;border:1px solid rgba(34,197,94,0.3);">
                        <i class="bi bi-check-circle me-1"></i>Simpan Gambar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Camera Stream Modal -->
    <div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background:#1a1f2e;border:1px solid rgba(255,255,255,0.1);">
                <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                    <h5 class="modal-title" id="cameraModalLabel" style="color:white;">
                        <i class="bi bi-camera-video me-2"></i><span id="cameraModalTitle">Camera</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <video id="cameraStream" width="100%" height="400" autoplay playsinline muted style="background: #000; border-radius: 8px; object-fit: cover; display: block;"></video>
                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                </div>
                <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.1);">
                    <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">Tutup</button>
                    <button type="button" class="btn btn-sm" onclick="captureImage()" style="background:rgba(0,150,255,0.2);color:#60b4ff;border:1px solid rgba(0,150,255,0.3);">
                        <i class="bi bi-camera me-1"></i>Ambil Foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <!-- Camera Capture Section -->
            <div class="d-flex align-items-center gap-2" style="flex: 1; min-width: 300px;">
                <span style="font-size:12px;color:rgba(255,255,255,0.5);">📷 Capture:</span>
                <button class="btn btn-sm" id="captureEsp32Btn" onclick="captureFromESP32()" style="background:rgba(102,126,234,0.2);color:#60b4ff;border:1px solid rgba(102,126,234,0.3);">
                    <i class="bi bi-camera me-1"></i>ESP32-CAM
                </button>
                <button class="btn btn-sm" id="captureUsbBtn" onclick="captureFromUSB()" style="background:rgba(168,85,247,0.2);color:#a855f7;border:1px solid rgba(168,85,247,0.3);">
                    <i class="bi bi-camera2 me-1"></i>USB Camera
                </button>
                <div id="captureStatus" style="font-size:11px;color:rgba(255,255,255,0.5);margin-left:8px;"></div>
            </div>

            <!-- Class Selection Section -->
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:12px;color:rgba(255,255,255,0.5);">Pilih Kelas:</span>
                <!-- <button class="class-btn orang active" onclick="setClass(0, 'orang')">
                    <i class="bi bi-person me-1"></i>Orang <span class="shortcut-hint">0</span>
                </button>-->
                <button class="class-btn helm" onclick="setClass(1, 'helm')">
                    <i class="bi bi-exclamation-triangle me-1"></i>Helm <span class="shortcut-hint">1</span>
                </button>
                <button class="class-btn rompi" onclick="setClass(2, 'rompi')">
                    <i class="bi bi-person-badge me-1"></i>Rompi <span class="shortcut-hint">2</span>
                </button>
                <button class="class-btn sepatu" onclick="setClass(3, 'sepatu')">
                    <i class="bi bi-boot me-1"></i>Sepatu <span class="shortcut-hint">3</span>
                </button>
                <button class="class-btn earmuff" onclick="setClass(4, 'earmuff')">
                    <i class="bi bi-earbuds me-1"></i>Earmuff <span class="shortcut-hint">4</span>
                </button>
                <button class="class-btn masker" onclick="setClass(5, 'masker')">
                    <i class="bi bi-shield-check me-1"></i>Masker <span class="shortcut-hint">5</span>
                </button>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm" onclick="deleteSelectedBox()" style="background:rgba(239,68,68,0.2);color:#ef4444;border:1px solid rgba(239,68,68,0.3);">
                    <i class="bi bi-trash me-1"></i>Hapus Terpilih <span class="shortcut-hint">Del</span>
                </button>
                <button class="btn btn-sm" onclick="clearAllBoxes()" style="background:rgba(255,255,255,0.1);color:white;border:1px solid rgba(255,255,255,0.2);">
                    <i class="bi bi-x-circle me-1"></i>Clear All
                </button>
                <button class="btn btn-sm" onclick="saveLabels()" style="background:rgba(34,197,94,0.2);color:#22c55e;border:1px solid rgba(34,197,94,0.3);">
                    <i class="bi bi-check-circle me-1"></i>Simpan <span class="shortcut-hint">Ctrl+S</span>
                </button>
                <button class="btn btn-sm" onclick="markAsValid()" id="validBtn" style="background:rgba(0,150,255,0.2);color:#60b4ff;border:1px solid rgba(0,150,255,0.3);" title="Otomatis split 80% train 20% valid">
                    <i class="bi bi-check2-all me-1"></i>Valid <span class="shortcut-hint">V</span>
                </button>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- IMAGE LIST -->
        <div class="col-md-3">
            <div class="image-list">
                <div class="image-list-header">
                    <div style="font-size:13px;font-weight:600;">
                        <i class="bi bi-images me-1"></i>Daftar Gambar
                    </div>
                </div>
                
                <!-- Filter Tabs -->
                <div class="filter-tabs mb-3">
                    <button class="filter-tab active" onclick="setFilter('all')" id="filterAll">
                        Semua <span class="count" id="countAll">0</span>
                    </button>
                    <button class="filter-tab" onclick="setFilter('labeled')" id="filterLabeled">
                        <i class="bi bi-check-circle"></i> Labeled <span class="count" id="countLabeled">0</span>
                    </button>
                    <button class="filter-tab" onclick="setFilter('unlabeled')" id="filterUnlabeled">
                        <i class="bi bi-clock"></i> Unlabeled <span class="count" id="countUnlabeled">0</span>
                    </button>
                </div>
                
                <!-- Image Stats -->
                <div class="image-stats">
                    <div class="stat stat-labeled">
                        <i class="bi bi-check-circle-fill"></i>
                        <span id="statLabeled">0</span> labeled
                    </div>
                    <div class="stat stat-unlabeled">
                        <i class="bi bi-clock-fill"></i>
                        <span id="statUnlabeled">0</span> unlabeled
                    </div>
                </div>
                
                <div id="imageListContainer">
                    <!-- Image list will be populated by JS -->
                </div>
            </div>
        </div>
        
        <!-- CANVAS -->
        <div class="col-md-9">
            <div class="canvas-container" id="canvasContainer">
                <canvas id="annotationCanvas"></canvas>
            </div>
            <div class="mt-2 d-flex justify-content-between">
                <span style="font-size:11px;color:rgba(255,255,255,0.4);">
                    <i class="bi bi-info-circle me-1"></i>Gambar: <span id="currentImageName">-</span>
                </span>
                <span style="font-size:11px;color:rgba(255,255,255,0.4);">
                    Boxes: <span id="boxCount">0</span> | 
                    <span id="saveStatus" style="color:#22c55e;">Tersimpan</span>
                </span>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
const CLASSES = ['orang', 'helm', 'rompi', 'sepatu', 'earmuff', 'masker'];
const CLASS_COLORS = ['#fbbf24', '#ef4444', '#3b82f6', '#22c55e', '#a855f7', '#f97316'];

let currentClass = 0;
let currentImageIndex = 0;
let currentFilter = 'all';
let images = [];
let allImages = [];
let boxes = {};
let isDrawing = false;
let startX, startY;
let selectedBoxIndex = -1;
let currentImage = null;
let scale = 1;
let canvasEl;
let mouseX = 0;
let mouseY = 0;
let isMouseInsideCanvas = false;

const IMAGES_PATH = '{{ asset("yolo-server/dataset/images/train") }}';
const LABELS_PATH = '{{ asset("yolo-server/dataset/labels/train") }}';
const YOLO_SERVER_PATH = '{{ base_path("yolo-server") }}';

function init() {
    canvasEl = document.getElementById('annotationCanvas');
    if (canvasEl) {
        attachCanvasEvents(canvasEl);
    }

    // Load boxes dari localStorage lebih dulu
    const savedBoxes = localStorage.getItem('apd_annotation_boxes');
    if (savedBoxes) {
        try {
            boxes = JSON.parse(savedBoxes);
            console.log('✅ Loaded boxes from localStorage:', Object.keys(boxes).length, 'images');
        } catch (e) {
            console.error('❌ Failed to parse localStorage boxes:', e);
            boxes = {};
        }
    } else {
        boxes = {};
        console.log('ℹ️ No cached boxes in localStorage');
    }

    loadImagesList();
    document.addEventListener('keydown', handleKeyboard);
    
    // Add cleanup when camera modal is closed
    const cameraModal = document.getElementById('cameraModal');
    if (cameraModal) {
        cameraModal.addEventListener('hidden.bs.modal', cleanupCameraStream);
    }
}

function attachCanvasEvents(canvas) {
    canvas.addEventListener('mousedown', function(e) {
        const rect = this.getBoundingClientRect();
        startX = e.clientX - rect.left;
        startY = e.clientY - rect.top;

        const imgName = getImageName(currentImageIndex);
        const imgBoxes = boxes[imgName] || [];
        // Konversi mouse coordinate ke image coordinate untuk collision detection
        const imgX = startX / scale;
        const imgY = startY / scale;
        selectedBoxIndex = imgBoxes.findIndex(box =>
            imgX >= box.x && imgX <= box.x + box.w && imgY >= box.y && imgY <= box.y + box.h
        );

        // If user clicked inside existing box, select it; otherwise start drawing a new one.
        isDrawing = selectedBoxIndex === -1;

        // Ensure we clear selection when starting a new box, so ketiga label bisa dibuat konsisten
        if (isDrawing) {
            selectedBoxIndex = -1;
        }

        drawCanvas();
    });

    canvas.addEventListener('mousemove', function(e) {
        const rect = this.getBoundingClientRect();
        const currentX = e.clientX - rect.left;
        const currentY = e.clientY - rect.top;
        mouseX = currentX;
        mouseY = currentY;
        isMouseInsideCanvas = true;

        if (!isDrawing) {
            drawCanvas();
            return;
        }

        const ctx = this.getContext('2d');
        drawCanvas();
        const x = Math.min(startX, currentX);
        const y = Math.min(startY, currentY);
        const w = Math.abs(currentX - startX);
        const h = Math.abs(currentY - startY);
        
        const color = CLASS_COLORS[currentClass];
        
        // Draw semi-transparent fill
        ctx.fillStyle = color + '25';
        ctx.fillRect(x, y, w, h);
        
        // Draw prominent dashed border
        ctx.strokeStyle = color;
        ctx.lineWidth = 3;
        ctx.setLineDash([8, 4]);  // 8px dash, 4px gap
        ctx.lineDashOffset = 0;
        ctx.strokeRect(x, y, w, h);
        ctx.setLineDash([]);  // Reset
        
        // Draw corner markers for precision
        const markerSize = 6;
        ctx.fillStyle = color;
        const corners = [
            { x: x, y: y },
            { x: x + w, y: y },
            { x: x, y: y + h },
            { x: x + w, y: y + h }
        ];
        corners.forEach(corner => {
            ctx.fillRect(corner.x - markerSize/2, corner.y - markerSize/2, markerSize, markerSize);
        });
        
        // Draw preview label banner
        if (w > 10 && h > 10) {
            ctx.font = 'bold 13px Arial, sans-serif';
            const labelText = CLASSES[currentClass];
            const labelWidth = ctx.measureText(labelText).width + 12;
            const bannerY = Math.max(0, y - 22);
            
            // Banner background
            ctx.fillStyle = color;
            ctx.fillRect(x, bannerY, labelWidth, 20);
            
            // Banner border
            ctx.strokeStyle = color;
            ctx.lineWidth = 2;
            ctx.setLineDash([]);
            ctx.strokeRect(x, bannerY, labelWidth, 20);
            
            // Label text
            ctx.fillStyle = '#ffffff';
            ctx.textBaseline = 'middle';
            ctx.textAlign = 'left';
            ctx.fillText(labelText, x + 6, bannerY + 10);
            
            // Dimension text
            ctx.font = '10px Arial, sans-serif';
            ctx.fillStyle = 'rgba(255,255,255,0.7)';
            ctx.fillText(`${Math.round(w)}×${Math.round(h)}`, x + 6, y + h + 14);
        }
    });

    canvas.addEventListener('mouseleave', function() {
        isMouseInsideCanvas = false;
        if (isDrawing) {
            isDrawing = false;
        }
        drawCanvas();
    });

    canvas.addEventListener('mouseup', function(e) {
        if (!isDrawing) return;
        isDrawing = false;
        const rect = this.getBoundingClientRect();
        const endX = e.clientX - rect.left;
        const endY = e.clientY - rect.top;
        const x = Math.min(startX, endX);
        const y = Math.min(startY, endY);
        const w = Math.abs(endX - startX);
        const h = Math.abs(endY - startY);

        if (w > 5 && h > 5) {
            const imgName = getImageName(currentImageIndex);
            if (!boxes[imgName]) {
                boxes[imgName] = [];
            }
            // Konversi ke image coordinate (bagi dengan scale) sebelum simpan
            const newBox = { 
                x: x / scale, 
                y: y / scale, 
                w: w / scale, 
                h: h / scale, 
                classId: currentClass 
            };
            boxes[imgName].push(newBox);
            selectedBoxIndex = boxes[imgName].length - 1;
            
            console.log(`✅ Box ${selectedBoxIndex + 1} ditambahkan ke "${imgName}". Total boxes: ${boxes[imgName].length}`);
            console.log('Box details:', newBox);
            
            updateBoxCount();
            localStorage.setItem('apd_annotation_boxes', JSON.stringify(boxes));
        }

        drawCanvas();
    });
}

async function loadImagesList() {
    try {
        const response = await fetch('/api/annotation/images');
        if (response.ok) {
            const data = await response.json();
            if (data.images && data.images.length > 0) {
                allImages = data.images.map(img => ({
                    id: img.id,
                    filename: img.filename,
                    path: img.path,
                    folder: img.folder,
                    apdType: img.apd_type,
                    label: img.label,
                    isLabeled: img.is_labeled
                }));
                images = [...allImages];
                renderImageList();
                updateFilterStats();
                if (images.length > 0) {
                    loadImage(0);
                }
            } else {
                showEmptyState();
            }
        } else {
            showEmptyState();
        }
    } catch (e) {
        console.error('Error loading images:', e);
        showEmptyState();
    }
}

function showEmptyState() {
    images = [];
    document.getElementById('imageListContainer').innerHTML = 
        '<div style="color:rgba(255,255,255,0.5);font-size:12px;padding:12px;text-align:center;">' +
        '<i class="bi bi-images" style="font-size:24px;margin-bottom:8px;"></i><br>' +
        'Belum ada gambar<br><br>' +
        '<small>Upload gambar di halaman<br><code style="color:#22c55e;">Training YOLO</code></small>' +
        '</div>';
    document.getElementById('currentImageName').textContent = 'Tidak ada';
    document.getElementById('boxCount').textContent = '0';
}

function renderImageList() {
    const container = document.getElementById('imageListContainer');
    container.innerHTML = '';
    if (images.length === 0) {
        container.innerHTML = '<div style="color:rgba(255,255,255,0.5);font-size:12px;">Tidak ada gambar</div>';
        return;
    }
    images.forEach((img, index) => {
        const imgName = typeof img === 'string' ? img : (img.filename || img);
        const div = document.createElement('div');
        div.className = 'image-item' + (index === currentImageIndex ? ' active' : '');
        
        const nameSpan = document.createElement('span');
        nameSpan.className = 'image-item-name';
        nameSpan.textContent = imgName.length > 25 ? imgName.substring(0, 22) + '...' : imgName;
        nameSpan.title = imgName;
        nameSpan.onclick = () => loadImage(index);
        
        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'image-item-delete';
        deleteBtn.innerHTML = '<i class="bi bi-trash" style="font-size: 10px;"></i>';
        deleteBtn.title = 'Hapus gambar';
        deleteBtn.onclick = (e) => {
            e.stopPropagation();
            deleteImageFile(imgName, index);
        };
        
        div.appendChild(nameSpan);
        div.appendChild(deleteBtn);
        
        if (boxes[imgName] && boxes[imgName].length > 0) {
            div.classList.add('annotated');
        }
        container.appendChild(div);
    });
}

async function loadImage(index) {
    if (index < 0 || index >= images.length) return;
    currentImageIndex = index;
    selectedBoxIndex = -1;

    const imgData = images[index];
    const imgName = imgData.filename || imgData;
    const imgPath = imgData.path || (IMAGES_PATH + '/' + imgName);
    const folder = imgData.folder || (imgData.path && (imgData.path.includes('/val/') || imgData.path.includes('/valid/')) ? 'val' : 'train');

    document.getElementById('currentImageName').textContent = imgName;
    renderImageList();

    const canvas = document.getElementById('annotationCanvas');

    const img = new Image();
    img.onload = async function() {
        currentImage = img;
        const container = document.getElementById('canvasContainer');
        const maxWidth = container.clientWidth - 20;
        const maxHeight = 600;
        scale = Math.min(maxWidth / img.width, maxHeight / img.height, 1);

        canvas.width = Math.floor(img.width * scale);
        canvas.height = Math.floor(img.height * scale);
        canvas.style.width = (canvas.width) + 'px';
        canvas.style.height = (canvas.height) + 'px';

        await loadLabelsForImage(folder, imgName, img.naturalWidth || img.width, img.naturalHeight || img.height);

        drawCanvas();
        updateBoxCount();
    };

    const apiRelativePath = `api/annotation/image/${folder}/${encodeURIComponent(imgName)}`;
    const candidates = [
        imgPath,
        apiRelativePath,
        '/' + apiRelativePath
    ];
    let candidateIndex = 0;

    const tryNextCandidate = () => {
        if (candidateIndex >= candidates.length) {
            console.error('Failed to load image (all candidates):', candidates);
            alert('Gagal memuat gambar: ' + imgName);
            return;
        }

        const nextPath = candidates[candidateIndex++];
        console.warn('Trying image path:', nextPath);
        img.src = nextPath + (nextPath.includes('?') ? '&' : '?') + 't=' + Date.now();
    };

    img.onerror = function() {
        tryNextCandidate();
    };

    tryNextCandidate();
}

async function loadLabelsForImage(folder, imgName, imgWidth, imgHeight) {
    // Check local boxes dulu
    const hasLocalBoxes = boxes[imgName] && boxes[imgName].length > 0;
    if (hasLocalBoxes) {
        const imgData = images[currentImageIndex];
        if (imgData) {
            imgData.isLabeled = true;
        }
        console.log(`ℹ️ Image "${imgName}" sudah punya ${boxes[imgName].length} local boxes`);
    }

    try {
        const response = await fetch(`/api/annotation/labels/${folder}/${encodeURIComponent(imgName)}`);
        if (!response.ok) {
            console.log(`ℹ️ No server labels for "${imgName}" (file tidak ada di server)`);
            return;
        }
        
        const data = await response.json();
        if (!data.labels || !Array.isArray(data.labels)) return;
        
        const parsed = data.labels.map(label => {
            const x = (label.x_center - label.width / 2) * imgWidth;
            const y = (label.y_center - label.height / 2) * imgHeight;
            const w = label.width * imgWidth;
            const h = label.height * imgHeight;
            return { x, y, w, h, classId: label.class_id };
        });
        
        if (parsed.length > 0) {
            console.log(`✅ Loaded ${parsed.length} labels dari server untuk "${imgName}"`);
            // ONLY replace jika tidak ada local boxes - jangan overwrite
            if (!hasLocalBoxes) {
                boxes[imgName] = parsed;
            } else {
                console.log(`⚠️ Keeping ${boxes[imgName].length} local boxes (ignoring ${parsed.length} server labels)`);
            }
            
            const imgData = images[currentImageIndex];
            if (imgData) {
                imgData.isLabeled = true;
            }
            renderImageList();
            updateFilterStats();
            drawCanvas();
            updateBoxCount();
        }
    } catch (e) {
        console.warn('❌ Error loading labels for', imgName, e);
    }
}

function getImageName(index) {
    const img = images[index];
    if (!img) {
        return '';
    }
    return typeof img === 'string' ? img : (img.filename || img);
}

async function deleteImageFile(imgName, index) {
    if (!confirm(`Apakah Anda yakin ingin menghapus gambar:\n\n${imgName}?\n\nTindakan ini tidak dapat dibatalkan.`)) {
        return;
    }
    
    try {
        showStatus('Menghapus gambar...', 'info');
        
        const response = await fetch('{{ route("labeling.delete") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                image_name: imgName
            })
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            showStatus('Gambar berhasil dihapus!', 'success');
            
            // Remove from local arrays
            images = images.filter(img => (img.filename || img) !== imgName);
            allImages = allImages.filter(img => (img.filename || img) !== imgName);
            
            // Remove associated boxes
            delete boxes[imgName];
            localStorage.setItem('apd_annotation_boxes', JSON.stringify(boxes));
            
            // Update UI
            renderImageList();
            updateFilterStats();
            
            // Load next or previous image
            if (images.length > 0) {
                const newIndex = Math.min(index, images.length - 1);
                loadImage(newIndex);
            } else {
                document.getElementById('annotationCanvas').getContext('2d').clearRect(0, 0, document.getElementById('annotationCanvas').width, document.getElementById('annotationCanvas').height);
                document.getElementById('currentImageName').textContent = '-';
                document.getElementById('boxCount').textContent = '0';
            }
        } else {
            showStatus('Gagal menghapus: ' + (data.message || 'Unknown error'), 'error');
            console.error('Delete error:', data);
        }
    } catch (error) {
        showStatus('Error: ' + error.message, 'error');
        console.error('Delete image error:', error);
    }
}

function drawCanvas() {
    const canvas = document.getElementById('annotationCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    const imgName = getImageName(currentImageIndex);
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    if (currentImage) {
        ctx.drawImage(currentImage, 0, 0, canvas.width, canvas.height);
    }
    const imgBoxes = imgName ? (boxes[imgName] || []) : [];
    
    if (imgBoxes.length > 0) {
        console.log(`🎨 Drawing ${imgBoxes.length} boxes untuk "${imgName}"`);
    }
    
    imgBoxes.forEach((box, idx) => {
        drawBox(ctx, box, idx === selectedBoxIndex);
    });

    // Dashed crosshair guide follows mouse for more precise labeling.
    if (isMouseInsideCanvas && currentImage) {
        drawMouseGuide(ctx, mouseX, mouseY);
    }
}

function drawMouseGuide(ctx, x, y) {
    const w = ctx.canvas.width;
    const h = ctx.canvas.height;

    ctx.save();
    ctx.strokeStyle = 'rgba(96,180,255,0.8)';
    ctx.lineWidth = 1;
    ctx.setLineDash([6, 6]);

    // Horizontal line
    ctx.beginPath();
    ctx.moveTo(0, y);
    ctx.lineTo(w, y);
    ctx.stroke();

    // Vertical line
    ctx.beginPath();
    ctx.moveTo(x, 0);
    ctx.lineTo(x, h);
    ctx.stroke();

    // Small center marker
    ctx.setLineDash([]);
    ctx.fillStyle = 'rgba(96,180,255,0.95)';
    ctx.beginPath();
    ctx.arc(x, y, 2.5, 0, Math.PI * 2);
    ctx.fill();
    ctx.restore();
}

function drawBox(ctx, box, isSelected) {
    // Validasi classId
    const classId = box.classId || 0;
    if (classId < 0 || classId >= CLASSES.length) {
        console.warn('⚠️ Invalid classId:', classId);
        return;
    }
    
    const color = CLASS_COLORS[classId] || '#ffffff';
    const x = box.x * scale;
    const y = box.y * scale;
    const w = box.w * scale;
    const h = box.h * scale;

    const centerX = x + w / 2;
    const centerY = y + h / 2;

    // Set font sebelum measureText
    ctx.font = 'bold 13px Arial, sans-serif';
    const labelText = CLASSES[classId];
    const textMetrics = ctx.measureText(labelText);
    const labelWidth = textMetrics.width + 12;
    const labelHeight = 22;

    // Fill and frame
    ctx.fillStyle = color + '30';
    ctx.fillRect(x, y, w, h);
    ctx.strokeStyle = isSelected ? '#fff' : color;
    ctx.lineWidth = isSelected ? 3 : 2;
    ctx.strokeRect(x, y, w, h);

    // Label banner (atas box)
    const bannerY = Math.max(0, y - labelHeight);
    ctx.fillStyle = color;
    ctx.fillRect(x, bannerY, labelWidth, labelHeight);
    
    // Border banner
    ctx.strokeStyle = color;
    ctx.lineWidth = 1;
    ctx.strokeRect(x, bannerY, labelWidth, labelHeight);
    
    // Text label (putih, bold)
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 13px Arial, sans-serif';
    ctx.textBaseline = 'middle';
    ctx.textAlign = 'left';
    const textX = x + 6;
    const textY = bannerY + labelHeight / 2;
    ctx.fillText(labelText, textX, textY);

    // Center marker for precision
    ctx.strokeStyle = '#ffffff';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(centerX - 6, centerY);
    ctx.lineTo(centerX + 6, centerY);
    ctx.moveTo(centerX, centerY - 6);
    ctx.lineTo(centerX, centerY + 6);
    ctx.stroke();

    ctx.fillStyle = '#ffffff';
    ctx.beginPath();
    ctx.arc(centerX, centerY, 2.5, 0, Math.PI * 2);
    ctx.fill();

    // Coordinates text near center (small, non-obtrusive)
    const coordText = `${Math.round(box.x)},${Math.round(box.y)} ${Math.round(box.w)}x${Math.round(box.h)}`;
    ctx.fillStyle = 'rgba(255,255,255,0.85)';
    ctx.font = '10px Arial, sans-serif';
    ctx.textAlign = 'left';
    ctx.textBaseline = 'top';
    ctx.fillText(coordText, x + 4, y + Math.min(h + 4, ctx.canvas.height - 14));
}

function updateBoxCount() {
    const imgName = getImageName(currentImageIndex);
    const count = (boxes[imgName] || []).length;
    document.getElementById('boxCount').textContent = count;
}


function setClass(classId, className) {
    currentClass = classId;
    document.querySelectorAll('.class-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector('.class-btn.' + className).classList.add('active');
}

function prevImage() {
    if (currentImageIndex > 0) {
        loadImage(currentImageIndex - 1);
    }
}

function nextImage() {
    if (currentImageIndex < images.length - 1) {
        loadImage(currentImageIndex + 1);
    }
}

function deleteSelectedBox() {
    if (selectedBoxIndex >= 0) {
        const imgName = getImageName(currentImageIndex);
        boxes[imgName].splice(selectedBoxIndex, 1);
        selectedBoxIndex = -1;
        updateBoxCount();
        drawCanvas();
        showSaveStatus('Dihapus');
    }
}

function clearAllBoxes() {
    const imgName = getImageName(currentImageIndex);
    if (boxes[imgName]) {
        boxes[imgName] = [];
        updateBoxCount();
        drawCanvas();
        showSaveStatus('Cleared');
    }
}

function saveLabels() {
    const imgName = getImageName(currentImageIndex);
    const imgBoxes = boxes[imgName] || [];
    let labelContent = '';

    const imgWidth = currentImage?.naturalWidth || currentImage?.width || 1;
    const imgHeight = currentImage?.naturalHeight || currentImage?.height || 1;

    imgBoxes.forEach(box => {
        const xCenter = (box.x + box.w / 2) / imgWidth;
        const yCenter = (box.y + box.h / 2) / imgHeight;
        const width = box.w / imgWidth;
        const height = box.h / imgHeight;
        labelContent += `${box.classId} ${xCenter.toFixed(6)} ${yCenter.toFixed(6)} ${width.toFixed(6)} ${height.toFixed(6)}\n`;
    });

    localStorage.setItem('apd_annotation_boxes', JSON.stringify(boxes));
    const imgData = images[currentImageIndex];
    const folder = (imgData && imgData.path && (imgData.path.includes('/val/') || imgData.path.includes('/valid/'))) ? 'val' : 'train';
    fetch('{{ route("labeling.save") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            image_name: imgName,
            image: imgName,
            folder: folder,
            labels: imgBoxes.map(box => ({
                class_id: box.classId,
                x_center: (box.x + box.w / 2) / imgWidth,
                y_center: (box.y + box.h / 2) / imgHeight,
                width: box.w / imgWidth,
                height: box.h / imgHeight
            }))
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const imgData = images[currentImageIndex];
            if (imgData) {
                imgData.isLabeled = imgBoxes.length > 0;
            }
            renderImageList();
            updateFilterStats();
            drawCanvas();
            showSaveStatus('Tersimpan ke server!');
        } else {
            showSaveStatus('Gagal: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error saving labels:', error);
        showSaveStatus('Error: ' + error.message);
    });
    console.log('Labels for ' + imgName + ':');
    console.log(labelContent);
}

function showSaveStatus(msg) {
    const el = document.getElementById('saveStatus');
    el.textContent = msg;
    el.style.color = '#22c55e';
    setTimeout(() => {
        el.textContent = 'Tersimpan';
    }, 2000);
}

function handleKeyboard(e) {
    if (e.key >= '1' && e.key <= '6') {
        const classId = parseInt(e.key) - 1;
        setClass(classId, CLASSES[classId]);
    }
    if (e.key === 'a' || e.key === 'ArrowLeft') {
        prevImage();
    }
    if (e.key === 'd' || e.key === 'ArrowRight') {
        nextImage();
    }
    if (e.key === 'Delete' || e.key === 'Backspace') {
        deleteSelectedBox();
    }
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        saveLabels();
    }
    if (e.key === 'v' || e.key === 'V') {
        markAsValid();
    }
}

// ============================================
// CAMERA CAPTURE FUNCTIONS
// ============================================
let currentCaptureSource = null;
let lastCaptureData = null;

const esp32CameraIp = '{{ config('services.esp32_camera.ip', '192.168.0.100') }}';
const esp32CameraPort = {{ config('services.esp32_camera.port', 81) }};

async function ensurePythonApiRunning() {
    // Only check status; do NOT start the server automatically.
    showStatus('Mengecek status Python API...', 'info');

    try {
        const response = await fetch('/api/server/status');
        if (response.ok) {
            const data = await response.json();
            if (data && data.status === 'healthy') {
                showStatus('Python API berjalan', 'success');
            } else {
                showStatus('Python API tidak berjalan. Tekan "Start Python API" jika ingin menjalankan.', 'warning');
            }
        } else {
            showStatus('Python API tidak berjalan. Tekan "Start Python API" jika ingin menjalankan.', 'warning');
        }
    } catch (error) {
        showStatus('Tidak dapat mengecek Python API', 'error');
        console.error('Python API status error:', error);
    }

    // Return true to allow capture to proceed; do not block.
    return true;
}

async function startPythonApi() {
    showStatus('Memulai Python API...', 'info');

    try {
        const response = await fetch('/api/server/start', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        });

        const data = await response.json();

        if (response.ok && data && (data.status === 'started' || data.status === 'already_running')) {
            showStatus('Python API berhasil dijalankan', 'success');
            return true;
        }

        const msg = (data && data.message) ? data.message : response.statusText;
        showStatus('Gagal menjalankan Python API: ' + msg, 'error');
        return false;
    } catch (error) {
        showStatus('Error menjalankan Python API: ' + error.message, 'error');
        console.error('Python API start error:', error);
        return false;
    }
}

async function captureFromESP32() {
    currentCaptureSource = 'esp32';
    document.getElementById('cameraModalTitle').textContent = 'ESP32-CAM';

    if (!(await ensurePythonApiRunning())) {
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
    showStatus('Connecting to ESP32-CAM...', 'info');
    
    try {
        const videoElement = document.getElementById('cameraStream');
        const modalBody = videoElement.parentElement;
        
        if (!esp32CameraIp) {
            showStatus('ESP32-CAM IP belum dikonfigurasi. Periksa .env atau pengaturan alarm.', 'error');
            return;
        }

        // Create img element for MJPEG stream
        const img = document.createElement('img');
        img.id = 'esp32Stream';
        img.src = `http://${esp32CameraIp}:${esp32CameraPort}/stream`;
        img.style.cssText = 'width:100%; max-height:400px; border-radius:8px; object-fit:cover; background:#000; display:block;';
        img.onerror = function() {
            showStatus('Gagal terhubung ke ESP32-CAM. Periksa alamat IP dan koneksi.', 'error');
        };
        img.onload = function() {
            showStatus('ESP32-CAM stream berhasil dimuat', 'success');
        };
        
        // Hide video, show img
        videoElement.style.display = 'none';
        if (document.getElementById('esp32Stream')) {
            document.getElementById('esp32Stream').remove();
        }
        modalBody.insertBefore(img, videoElement);
        
        modal.show();
    } catch (error) {
        showStatus('Error: ' + error.message, 'error');
        console.error('ESP32 capture error:', error);
        modal.show();
    }
}

async function captureFromUSB() {
    currentCaptureSource = 'usb';
    document.getElementById('cameraModalTitle').textContent = 'USB Camera';

    if (!(await ensurePythonApiRunning())) {
        return;
    }
    
    try {
        const video = document.getElementById('cameraStream');
        
        // Stop any existing ESP32 stream
        const espImg = document.getElementById('esp32Stream');
        if (espImg) {
            espImg.remove();
        }
        
        // Reset video element display
        video.style.display = 'block';
        
        // Stop any existing streams
        if (video.srcObject) {
            video.srcObject.getTracks().forEach(track => track.stop());
        }
        
        // Request new stream
        const stream = await navigator.mediaDevices.getUserMedia({ 
            video: { width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false 
        });
        
        video.srcObject = stream;
        
        // Explicit play with error handling
        try {
            await video.play();
        } catch (playError) {
            if (playError.name === 'NotAllowedError') {
                showStatus('Browser blocked autoplay. Please click the video and try again.', 'error');
            } else {
                showStatus('Failed to play video: ' + playError.message, 'error');
            }
            stream.getTracks().forEach(track => track.stop());
            return;
        }
        
        // Wait for video metadata to load
        await new Promise((resolve, reject) => {
            if (video.readyState >= 2) {
                resolve();
            } else {
                const timeout = setTimeout(() => {
                    reject(new Error('Video stream timeout'));
                }, 5000);
                
                video.addEventListener('loadedmetadata', () => {
                    clearTimeout(timeout);
                    resolve();
                }, { once: true });
                
                video.addEventListener('error', () => {
                    clearTimeout(timeout);
                    reject(new Error('Video stream error'));
                }, { once: true });
            }
        });
        
        const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
        modal.show();
        showStatus('USB Camera ready', 'success');
    } catch (error) {
        let errorMsg = error.message;
        
        if (error.name === 'NotAllowedError') {
            errorMsg = 'Camera permission denied. Please allow camera access in browser settings.';
        } else if (error.name === 'NotFoundError') {
            errorMsg = 'No camera found. Check if camera is connected.';
        } else if (error.name === 'NotReadableError') {
            errorMsg = 'Camera is in use by another application.';
        } else if (error.name === 'TypeError') {
            errorMsg = 'HTTPS required for camera access (localhost ok for dev).';
        }
        
        showStatus('Camera Error: ' + errorMsg, 'error');
        console.error('USB Camera error:', error);
    }
}

function captureImage() {
    const video = document.getElementById('cameraStream');
    const espImg = document.getElementById('esp32Stream');
    const canvas = document.getElementById('cameraCanvas');
    const ctx = canvas.getContext('2d');
    
    let imageData = null;
    
    if (espImg && espImg.style.display !== 'none') {
        // Capturing from ESP32-CAM MJPEG stream
        try {
            canvas.width = espImg.naturalWidth || 640;
            canvas.height = espImg.naturalHeight || 480;
            ctx.drawImage(espImg, 0, 0);
            imageData = canvas.toDataURL('image/jpeg', 0.95);
        } catch (error) {
            showStatus('Failed to capture from ESP32-CAM: ' + error.message, 'error');
            console.error('ESP32 capture error:', error);
            return;
        }
    } else {
        // Capturing from USB camera
        canvas.width = video.videoWidth || 1280;
        canvas.height = video.videoHeight || 720;
        
        try {
            ctx.drawImage(video, 0, 0);
            imageData = canvas.toDataURL('image/jpeg', 0.95);
        } catch (error) {
            showStatus('Failed to capture from camera: ' + error.message, 'error');
            console.error('Camera capture error:', error);
            return;
        }
    }
    
    lastCaptureData = {
        data: imageData,
        source: currentCaptureSource,
        timestamp: new Date().toISOString()
    };
    
    // Show preview
    document.getElementById('capturePreviewImg').src = imageData;
    document.getElementById('captureFilename').value = '';
    
    // Close camera modal and show capture preview
    const cameraModal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
    cameraModal.hide();
    
    const captureModal = new bootstrap.Modal(document.getElementById('captureModal'));
    captureModal.show();
    
    showStatus('Image captured! Click Save to add to dataset', 'success');
}

function retakeCaptureImage() {
    const captureModal = bootstrap.Modal.getInstance(document.getElementById('captureModal'));
    captureModal.hide();
    
    const cameraModal = new bootstrap.Modal(document.getElementById('cameraModal'));
    cameraModal.show();
}

function cleanupCameraStream() {
    const video = document.getElementById('cameraStream');
    if (video && video.srcObject) {
        video.srcObject.getTracks().forEach(track => track.stop());
        video.srcObject = null;
    }
}

async function saveCaptureImage() {
    if (!lastCaptureData) {
        showStatus('No image captured', 'error');
        return;
    }
    
    try {
        const filename = document.getElementById('captureFilename').value || 
                        `capture_${currentCaptureSource}_${Date.now()}.jpg`;
        
        const formData = new FormData();
        
        // Convert data URL to blob
        const response = await fetch(lastCaptureData.data);
        const blob = await response.blob();
        
        formData.append('image', blob, filename);
        formData.append('folder', 'train');
        formData.append('source', currentCaptureSource);
        
        showStatus('Saving image...', 'info');
        
        const uploadResponse = await fetch('{{ route("labeling.upload") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });
        
        const data = await uploadResponse.json();
        
        if (uploadResponse.ok) {
            showStatus('Image saved successfully!', 'success');
            const captureModal = bootstrap.Modal.getInstance(document.getElementById('captureModal'));
            captureModal.hide();
            lastCaptureData = null;
            loadImagesList();
        } else {
            showStatus('Failed to save: ' + (data.message || 'Unknown error'), 'error');
        }
    } catch (error) {
        showStatus('Error saving image: ' + error.message, 'error');
        console.error('Save error:', error);
    }
}

function showStatus(message, type = 'info') {
    const statusEl = document.getElementById('captureStatus');
    if (statusEl) {
        statusEl.textContent = message;
        statusEl.style.color = type === 'error' ? '#ef4444' : type === 'success' ? '#22c55e' : 'rgba(255,255,255,0.5)';
    }
}

window.addEventListener('load', init);

document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const progressBar = document.querySelector('#uploadProgress .progress-bar');
    const progressContainer = document.getElementById('uploadProgress');
    progressContainer.style.display = 'block';
    progressBar.style.width = '0%';
    try {
        const response = await fetch('{{ route("labeling.upload") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        const data = await response.json();
        if (response.ok) {
            alert('Upload berhasil! ' + (data.success || '') + ' gambar diupload.');
            const modal = bootstrap.Modal.getInstance(document.getElementById('uploadModal'));
            modal.hide();
            document.getElementById('uploadForm').reset();
            document.getElementById('uploadPreview').innerHTML = '';
            loadImagesList();
        } else {
            alert('Upload gagal: ' + (data.message || 'Terjadi kesalahan'));
        }
    } catch (error) {
        console.error('Upload error:', error);
        alert('Terjadi kesalahan saat upload');
    }
});

document.getElementById('imageInput').addEventListener('change', function(e) {
    const preview = document.getElementById('uploadPreview');
    preview.innerHTML = '';
    const files = Array.from(e.target.files);
    files.forEach((file) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.style.cssText = 'width:80px;height:80px;overflow:hidden;border-radius:8px;position:relative;';
                div.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">';
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
});

function setFilter(filter) {
    currentFilter = filter;
    document.querySelectorAll('.filter-tab').forEach(tab => tab.classList.remove('active'));
    document.getElementById('filter' + filter.charAt(0).toUpperCase() + filter.slice(1)).classList.add('active');
    applyFilter();
}

function applyFilter() {
    if (currentFilter === 'all') {
        images = [...allImages];
    } else if (currentFilter === 'labeled') {
        images = allImages.filter(img => img.isLabeled);
    } else if (currentFilter === 'unlabeled') {
        images = allImages.filter(img => !img.isLabeled);
    }
    currentImageIndex = 0;
    renderImageList();
    updateFilterStats();
    if (images.length > 0) { loadImage(0); } else { showEmptyState(); }
}

function updateFilterStats() {
    const labeledCount = allImages.filter(img => img.isLabeled).length;
    const unlabeledCount = allImages.length - labeledCount;
    document.getElementById('countAll').textContent = allImages.length;
    document.getElementById('countLabeled').textContent = labeledCount;
    document.getElementById('countUnlabeled').textContent = unlabeledCount;
    document.getElementById('statLabeled').textContent = labeledCount;
    document.getElementById('statUnlabeled').textContent = unlabeledCount;
}

// Automatic 80% train, 20% valid split
function markAsValid() {
    if (!confirm('Konfirmasi Split Data Otomatis:\n\n- 80% data akan di folder TRAIN\n- 20% data akan di folder VALID\n\nSistem akan memilih 20% gambar secara acak untuk valid.')) {
        return;
    }
    showSaveStatus('Memproses split data...');
    fetch('{{ route("labeling.valid") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            auto_split: true
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const moved = data.moved_count || 0;
            const train = data.train_count || 0;
            const valid = data.valid_count || 0;
            showSaveStatus('Split selesai!');
            alert('Split data selesai!\n\nTotal: ' + data.total_images + ' gambar\nTrain: ' + train + ' (80%)\nValid: ' + valid + ' (20%)\n\n' + moved + ' gambar dipindahkan ke folder valid');
            loadImagesList();
        } else {
            showSaveStatus('Gagal: ' + data.message);
            alert('Gagal: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error marking as valid:', error);
        showSaveStatus('Error: ' + error.message);
    });
}
</script>
@endsection
