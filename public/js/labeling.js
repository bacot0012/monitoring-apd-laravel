document.addEventListener('DOMContentLoaded', function () {
  // DOM elements
  const imageListContainer = document.getElementById('imageListContainer');
  const countAll = document.getElementById('countAll');
  const countLabeled = document.getElementById('countLabeled');
  const countUnlabeled = document.getElementById('countUnlabeled');
  const statLabeled = document.getElementById('statLabeled');
  const statUnlabeled = document.getElementById('statUnlabeled');
  const annotationCanvas = document.getElementById('annotationCanvas');
  const ctx = annotationCanvas ? annotationCanvas.getContext('2d') : null;
  const currentImageNameEl = document.getElementById('currentImageName');
  const boxCountEl = document.getElementById('boxCount');
  const saveStatusEl = document.getElementById('saveStatus');

  console.log('window.labelingData:', window.labelingData);

  // ================= DATA =================
  let images = [];
  let labeledImages = [];
  if (window.labelingData) {
    images = window.labelingData.images || [];
    labeledImages = window.labelingData.labeledImages || [];
  }
  const allImages = [...images, ...labeledImages];
  let currentImageIndex = -1;
  let currentImageSrc = '';
  let boxes = []; // [{class:0, x,y,w,h, selected:false}]
  let currentClass = 0;
  const classNames = ['orang', 'helm', 'rompi', 'sepatu', 'earmuff', 'masker'];
  const classColors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f9ca24', '#f0932b', '#eb4d4b'];

  // Current box being drawn
  let isDrawing = false;
  let startX, startY;

  // Filter
  let currentFilter = 'all';

// Update counts
  function updateCounts() {
    if (countAll) countAll.textContent = allImages.length;
    if (countLabeled) countLabeled.textContent = labeledImages.length;
    if (countUnlabeled) countUnlabeled.textContent = images.length;
    if (statLabeled) statLabeled.textContent = labeledImages.length;
    if (statUnlabeled) statUnlabeled.textContent = images.length;
  }
  updateCounts();

  // Canvas setup
  const img = new Image();

  // Auto-load first image if available
  if (allImages.length > 0) {
    loadImage(0);
  } else {
    console.log('No images available to load');
    if (currentImageNameEl) currentImageNameEl.textContent = 'No images';
  }
  function clearCanvas() {
    ctx.clearRect(0, 0, annotationCanvas.width, annotationCanvas.height);
  }

  function drawImage() {
    if (!currentImageSrc) return;
    img.src = currentImageSrc;
  }

  img.onload = function() {
    annotationCanvas.width = img.naturalWidth;
    annotationCanvas.height = img.naturalHeight;
    const scaleX = annotationCanvas.clientWidth / annotationCanvas.width;
    const scaleY = annotationCanvas.clientHeight / annotationCanvas.height;
    ctx.drawImage(img, 0, 0);
    drawBoxes();
  };

  // Load image with index
function loadImage(index) {
    if (index < 0 || index >= allImages.length) return;
    currentImageIndex = index;
    const filename = allImages[index].split('/').pop();
    currentImageSrc = allImages[index];  // Use full public URL from controller
    if (currentImageNameEl) currentImageNameEl.textContent = filename;
    boxes = []; // Clear boxes first
    loadExistingLabels(filename);
    drawImage();
    updateBoxCount();
  }

  // Stub: load existing labels
  function loadExistingLabels(filename) {
    // Later: fetch(`/labeling/labels/${filename}`)
    console.log('Loading labels for', filename);
    // Simulate empty
  }

  // Draw boxes
  function drawBoxes() {
    boxes.forEach((box, i) => {
      const color = classColors[box.class] || '#ff0000';
      ctx.strokeStyle = box.selected ? '#ffff00' : color;
      ctx.lineWidth = 3;
      ctx.strokeRect(box.x * annotationCanvas.width, box.y * annotationCanvas.height, 
                     box.w * annotationCanvas.width, box.h * annotationCanvas.height);
      // Label
      ctx.fillStyle = color;
      ctx.font = '20px Arial';
      ctx.fillText(`${classNames[box.class]}`, box.x * annotationCanvas.width, box.y * annotationCanvas.height - 5);
    });
  }

  // Mouse events for drawing
  annotationCanvas.addEventListener('mousedown', (e) => {
    const rect = annotationCanvas.getBoundingClientRect();
    const scaleX = annotationCanvas.width / rect.width;
    const scaleY = annotationCanvas.height / rect.height;
    startX = (e.clientX - rect.left) * scaleX;
    startY = (e.clientY - rect.top) * scaleY;
    isDrawing = true;
  });

  annotationCanvas.addEventListener('mousemove', (e) => {
    if (!isDrawing) return;
    const rect = annotationCanvas.getBoundingClientRect();
    const scaleX = annotationCanvas.width / rect.width;
    const scaleY = annotationCanvas.height / rect.height;
    const endX = (e.clientX - rect.left) * scaleX;
    const endY = (e.clientY - rect.top) * scaleY;
    const x = Math.min(startX, endX) / annotationCanvas.width;
    const y = Math.min(startY, endY) / annotationCanvas.height;
    const w = Math.abs(endX - startX) / annotationCanvas.width;
    const h = Math.abs(endY - startY) / annotationCanvas.height;
    boxes.push({class: currentClass, x, y, w, h, selected: false});
    clearCanvas();
    ctx.drawImage(img, 0, 0);
    drawBoxes();
  });

  annotationCanvas.addEventListener('mouseup', () => {
    isDrawing = false;
    updateBoxCount();
  });

  function updateBoxCount() {
    if (boxCountEl) boxCountEl.textContent = boxes.length;
  }

  // Save labels
  window.saveLabels = function() {
    if (!currentImageSrc || boxes.length === 0) {
      alert('No boxes to save or no image loaded');
      return;
    }
    const filename = currentImageSrc.split('/').pop().replace(/\.[^/.]+$/, '');
    const formData = new FormData();
    formData.append('image', `yolo-server/dataset/images/train/${filename}.jpg`); // Adjust ext
    formData.append('labels', JSON.stringify(boxes));
    fetch('/labeling/save', {
      method: 'POST',
      body: formData,
      headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    }).then(res => res.json()).then(data => {
      if (data.success) {
        if (saveStatusEl) saveStatusEl.style.color = '#22c55e';
        location.reload(); // Refresh lists
      }
    }).catch(err => console.error(err));
  };

  // Stubs for buttons
  window.setClass = function(cls, name) {
    currentClass = cls;
    document.querySelectorAll('.class-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
  };
  window.deleteSelectedBox = () => console.log('Delete');
  window.clearAllBoxes = () => { boxes = []; drawImage(); };
  window.markAsValid = () => console.log('Mark valid');
  window.prevImage = () => loadImage(currentImageIndex - 1);
  window.nextImage = () => loadImage(currentImageIndex + 1);
  window.setFilter = (filter) => { currentFilter = filter; /* impl later */ };

  // Upload (existing)
  const uploadForm = document.getElementById('uploadForm');
  if (uploadForm) {
    uploadForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const progress = document.getElementById('uploadProgress');
      if (progress) progress.style.display = 'block';
      fetch('/labeling/upload', {
        method: 'POST',
        body: formData,
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
      }).then(res => res.json()).then(data => {
        if (data.success) {
          alert('✅ Upload sukses! ' + data.count + ' gambar');
          location.reload();
        }
      }).catch(err => {
        console.error('Upload error:', err);
        alert('❌ Upload gagal');
        if (progress) progress.style.display = 'none';
      });
    });
  }

  // Image list
  if (imageListContainer) {
    imageListContainer.innerHTML = '';
    allImages.forEach((image, index) => {
      const filename = image.split('/').pop();
const imageUrl = image;  // Full URL already from controller
      const isLabeled = labeledImages.includes(image);
      const div = document.createElement('div');
      div.className = `image-item ${isLabeled ? 'labeled' : 'unlabeled'}`;
      div.style.cursor = 'pointer';
      div.innerHTML = `
        <img src="${imageUrl}" alt="${filename}" loading="lazy" style="width:100%;height:80px;object-fit:cover;border-radius:8px;">
        <div class="filename">${filename}</div>
        <div class="status">${isLabeled ? '✅ Labeled' : '⏳ Unlabeled'}</div>
      `;
      div.onclick = () => loadImage(index);
      imageListContainer.appendChild(div);
    });
  }

  // Keyboard
  document.addEventListener('keydown', (e) => {
    if (e.key >= '1' && e.key <= '6') {
      currentClass = parseInt(e.key) - 1;
    } else if (e.key === 'Delete') {
      window.deleteSelectedBox();
    } else if (e.ctrlKey && e.key === 's') {
      e.preventDefault();
      window.saveLabels();
    }
  });

  // Stub capture
  window.captureFromESP32 = () => alert('ESP32 capture stub - implement backend');
  window.captureFromUSB = () => alert('USB camera stub');
  window.startPythonApi = () => console.log('Start Python API stub');

  console.log('✅ Labeling JS initialized - drawing ready');
});
