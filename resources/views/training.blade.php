@extends('layout')

@section('title', 'Training YOLO')

@section('content')
<link rel="stylesheet" href="{{ asset('css/training.css') }}">

<div class="main-content">
    <div class="training-container">
        <!-- Header Section -->
        <div class="training-header">
            <h2>YOLO Model Training</h2>
            <p class="training-subtitle">Jalankan training model APD dari dataset labeling dan pantau status prosesnya langsung dari halaman ini.</p>
        </div>

        @if (session('msg'))
            <div class="alert alert-success training-alert" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('msg') }}</div>
            </div>
        @endif

        @if ($errors->has('training'))
            <div class="alert alert-danger training-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ $errors->first('training') }}</div>
            </div>
        @endif

        @if ($errors->any() && !$errors->has('training'))
            <div class="alert alert-danger training-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <!-- Training Statistics -->
        <div class="training-stats">
            <div class="stat-card">
                <div class="stat-value" id="epochsCompleted">{{ $trainingStatus['current_epoch'] ?? 0 }}</div>
                <div class="stat-label">Epochs Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="progressValue">{{ $trainingStatus['progress'] ?? 0 }}%</div>
                <div class="stat-label">Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="lossValue">{{ $trainingStatus['latest_loss'] ?? '-' }}</div>
                <div class="stat-label">Loss</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" id="accuracyValue">{{ $trainingStatus['latest_map50'] ?? '-' }}</div>
                <div class="stat-label">Accuracy</div>
            </div>
        </div>

        <div class="dataset-grid">
            <div class="dataset-card">
                <span>Train Images</span>
                <strong>{{ $datasetStats['train_images'] }}</strong>
            </div>
            <div class="dataset-card">
                <span>Train Labels</span>
                <strong>{{ $datasetStats['train_labels'] }}</strong>
            </div>
            <div class="dataset-card">
                <span>Val Images</span>
                <strong>{{ $datasetStats['val_images'] }}</strong>
            </div>
            <div class="dataset-card">
                <span>Val Labels</span>
                <strong>{{ $datasetStats['val_labels'] }}</strong>
            </div>
        </div>

        <!-- Training Controls Panel -->
        <div class="training-panel">
            <h3>Training Configuration</h3>
            
            <form method="POST" action="/training/start" class="training-form">
                @csrf
                
                <div class="form-group">
                    <label for="epochs">Number of Epochs</label>
                    <input type="number" id="epochs" name="epochs" value="{{ old('epochs', 50) }}" min="1" max="1000">
                </div>

                <div class="form-group">
                    <label for="batch_size">Batch Size</label>
                    <input type="number" id="batch_size" name="batch_size" value="{{ old('batch_size', 8) }}" min="1" max="256">
                </div>

                <div class="form-group">
                    <label for="learning_rate">Learning Rate</label>
                    <input type="number" id="learning_rate" name="learning_rate" value="{{ old('learning_rate', 0.001) }}" min="0.00001" max="0.1" step="0.00001">
                </div>

                <div class="form-group">
                    <label for="model_size">Model Size</label>
                    <select id="model_size" name="model_size">
                        <option value="nano" @selected(old('model_size', 'nano') === 'nano')>Nano (n) - Smallest</option>
                        <option value="small" @selected(old('model_size', 'nano') === 'small')>Small (s) - Balanced</option>
                        <option value="medium" @selected(old('model_size', 'nano') === 'medium')>Medium (m) - Recommended</option>
                        <option value="large" @selected(old('model_size', 'nano') === 'large')>Large (l) - Slower</option>
                    </select>
                </div>

                <div class="runtime-note">
                    <strong>Status:</strong>
                    <span id="trainingState">{{ strtoupper($trainingStatus['state'] ?? 'idle') }}</span>
                    <p id="trainingMessage">{{ $trainingStatus['message'] ?? 'Belum ada training yang berjalan.' }}</p>
                    <p><strong>Output Dir:</strong> <span id="outputDirText">{{ $trainingStatus['output_dir'] ?? '-' }}</span></p>
                    <p><strong>Best Model:</strong> <span id="bestModelText">{{ $trainingStatus['best_model'] ?? '-' }}</span></p>
                    @if (($datasetStats['val_images'] ?? 0) === 0)
                        <p class="note-warning">Folder validasi kosong. Sistem akan memakai data train sebagai fallback validasi agar training tetap bisa berjalan.</p>
                    @endif
                </div>

                <div class="button-group">
                    <button type="submit" id="startTrainingButton">
                        <i class="bi bi-play-fill"></i>
                        <span>Start Training</span>
                    </button>
                    <button type="button" id="stopTrainingButton" class="btn-stop" style="display: none;">
                        <i class="bi bi-stop-fill"></i>
                        <span>Stop Training</span>
                    </button>
                    <button type="reset" class="btn-secondary">
                        Reset Form
                    </button>
                </div>
            </form>
        </div>

        <!-- Progress Section -->
        <div class="progress-section">
            <h3>Training Progress</h3>
            <p id="progressText" style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 12px;">{{ $trainingStatus['message'] ?? 'Belum ada training yang berjalan.' }}</p>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: {{ $trainingStatus['progress'] ?? 0 }}%"></div>
            </div>
            <div class="log-panel">
                <div class="log-header">
                    <span>Training Log</span>
                    <small id="logPath">{{ $trainingStatus['log_path'] ?? '-' }}</small>
                </div>
                <pre id="trainingLog">{{ !empty($trainingStatus['log_tail']) ? implode("\n", $trainingStatus['log_tail']) : 'Belum ada log.' }}</pre>
            </div>

            <div class="log-panel" style="margin-top: 14px;">
                <div class="log-header">
                    <span>Info Model Real-time</span>
                    <small id="modelStateText">{{ strtoupper($trainingStatus['state'] ?? 'idle') }}</small>
                </div>
                <div style="padding: 12px 14px; font-size: 13px; color: rgba(255,255,255,0.85); line-height: 1.7;">
                    <div><strong>Waktu Selesai:</strong> <span id="finishedAtText">{{ $trainingStatus['finished_at'] ?? '-' }}</span></div>
                    <div><strong>Output Folder:</strong> <span id="outputDirTextPanel">{{ $trainingStatus['output_dir'] ?? '-' }}</span></div>
                    <div><strong>Model Terbaik:</strong> <span id="bestModelTextPanel">{{ $trainingStatus['best_model'] ?? '-' }}</span></div>
                    <div><strong>mAP50 Terakhir:</strong> <span id="latestMap50Text">{{ $trainingStatus['latest_map50'] ?? '-' }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');
    const epochsCompleted = document.getElementById('epochsCompleted');
    const progressValue = document.getElementById('progressValue');
    const lossValue = document.getElementById('lossValue');
    const accuracyValue = document.getElementById('accuracyValue');
    const trainingState = document.getElementById('trainingState');
    const trainingMessage = document.getElementById('trainingMessage');
    const outputDirText = document.getElementById('outputDirText');
    const bestModelText = document.getElementById('bestModelText');
    const modelStateText = document.getElementById('modelStateText');
    const finishedAtText = document.getElementById('finishedAtText');
    const outputDirTextPanel = document.getElementById('outputDirTextPanel');
    const bestModelTextPanel = document.getElementById('bestModelTextPanel');
    const latestMap50Text = document.getElementById('latestMap50Text');
    const trainingLog = document.getElementById('trainingLog');
    const logPath = document.getElementById('logPath');
    const startTrainingButton = document.getElementById('startTrainingButton');
    const stopTrainingButton = document.getElementById('stopTrainingButton');

    function renderTrainingStatus(status) {
        const progress = Number(status.progress || 0);
        const currentEpoch = Number(status.current_epoch || 0);

        progressFill.style.width = `${progress}%`;
        progressValue.textContent = `${progress}%`;
        epochsCompleted.textContent = String(currentEpoch);
        lossValue.textContent = status.latest_loss ?? '-';
        accuracyValue.textContent = status.latest_map50 ?? '-';
        trainingState.textContent = String(status.state || 'idle').toUpperCase();
        trainingMessage.textContent = status.message || 'Belum ada training yang berjalan.';
        outputDirText.textContent = status.output_dir || '-';
        bestModelText.textContent = status.best_model || '-';
        modelStateText.textContent = String(status.state || 'idle').toUpperCase();
        finishedAtText.textContent = status.finished_at || '-';
        outputDirTextPanel.textContent = status.output_dir || '-';
        bestModelTextPanel.textContent = status.best_model || '-';
        latestMap50Text.textContent = status.latest_map50 ?? '-';
        progressText.textContent = status.total_epochs
            ? `Epoch ${currentEpoch} dari ${status.total_epochs} • ${status.message || ''}`
            : (status.message || 'Belum ada training yang berjalan.');
        logPath.textContent = status.log_path || '-';
        trainingLog.textContent = Array.isArray(status.log_tail) && status.log_tail.length
            ? status.log_tail.join('\n')
            : 'Belum ada log.';

        startTrainingButton.disabled = status.state === 'running' || status.state === 'queued';
        stopTrainingButton.style.display = (status.state === 'running' || status.state === 'queued') ? 'inline-block' : 'none';
    }

    async function pollTrainingStatus() {
        try {
            const response = await fetch('{{ route('training.status') }}', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const status = await response.json();
            renderTrainingStatus(status);
        } catch (error) {
            progressText.textContent = 'Gagal memuat status training: ' + error.message;
        }
    }

    stopTrainingButton.addEventListener('click', async () => {
        if (!confirm('Apakah Anda yakin ingin menghentikan training?')) {
            return;
        }

        stopTrainingButton.disabled = true;
        stopTrainingButton.innerHTML = '<i class="bi bi-stop-fill"></i><span>Stopping...</span>';

        try {
            const response = await fetch('/training/stop', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();
            if (result.success) {
                alert('Training berhasil dihentikan.');
                pollTrainingStatus(); // Refresh status
            } else {
                alert('Gagal menghentikan training: ' + result.message);
            }
        } catch (error) {
            alert('Error: ' + error.message);
        } finally {
            stopTrainingButton.disabled = false;
            stopTrainingButton.innerHTML = '<i class="bi bi-stop-fill"></i><span>Stop Training</span>';
        }
    });

    // Initialize status polling onload and refresh every 4 seconds
    pollTrainingStatus();
    setInterval(pollTrainingStatus, 4000);
</script>
@endsection