@extends('layout')

@section('title', 'Pengaturan Alarm')

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 text-white" style="font-weight: 700;">Pengaturan Alarm ESP32-CAM</h3>
            <p class="text-white mb-0">Atur kapan buzzer berbunyi dan lampu merah menyala.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-sm" style="background: rgba(59,130,246,0.2); color: #60b4ff; border: 1px solid rgba(59,130,246,0.35);">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Validasi gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.12);">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('alarm-settings.update') }}">
                @csrf

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="enabled" name="enabled" value="1" {{ old('enabled', $setting->enabled) ? 'checked' : '' }}>
                    <label class="form-check-label text-white" for="enabled">Aktifkan alarm ESP32-CAM</label>
                </div>

                <div class="row g-3">
                    @php
                        $selectedFrame = old('target_frame', $setting->target_frame ?? 'frame1');
                        $frame1Defaults = is_array($setting->missing_labels_frame1 ?? null) && !empty($setting->missing_labels_frame1)
                            ? $setting->missing_labels_frame1
                            : ['masker', 'rompi', 'sepatu', 'helm'];
                        $frame2Defaults = is_array($setting->missing_labels_frame2 ?? null) && !empty($setting->missing_labels_frame2)
                            ? $setting->missing_labels_frame2
                            : ['earmuff'];
                        $selectedMissingLabels = old('missing_labels', $selectedFrame === 'frame2' ? $frame2Defaults : $frame1Defaults);
                        if (!is_array($selectedMissingLabels)) {
                            $selectedMissingLabels = [];
                        }
                    @endphp

                    <div class="col-md-6">
                        <label class="form-label text-white">Pilih Frame</label>
                        <select id="targetFrameSelect" name="target_frame" class="form-select" style="background-color: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: white;" required>
                            <option value="frame1" {{ $selectedFrame === 'frame1' ? 'selected' : '' }}>Frame 1</option>
                            <option value="frame2" {{ $selectedFrame === 'frame2' ? 'selected' : '' }}>Frame 2</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white d-block">Target APD Untuk Frame Dipilih:</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="missing_masker" name="missing_labels[]" value="masker" {{ in_array('masker', $selectedMissingLabels, true) ? 'checked' : '' }}>
                            <label class="form-check-label text-white" for="missing_masker">Masker</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="missing_rompi" name="missing_labels[]" value="rompi" {{ in_array('rompi', $selectedMissingLabels, true) ? 'checked' : '' }}>
                            <label class="form-check-label text-white" for="missing_rompi">Rompi</label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="missing_sepatu" name="missing_labels[]" value="sepatu" {{ in_array('sepatu', $selectedMissingLabels, true) ? 'checked' : '' }}>
                            <label class="form-check-label text-white" for="missing_sepatu">Sepatu</label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="missing_earmuff" name="missing_labels[]" value="earmuff" {{ in_array('earmuff', $selectedMissingLabels, true) ? 'checked' : '' }}>
                            <label class="form-check-label text-white" for="missing_earmuff">Earmuff</label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="missing_helm" name="missing_labels[]" value="helm" {{ in_array('helm', $selectedMissingLabels, true) ? 'checked' : '' }}>
                            <label class="form-check-label text-white" for="missing_helm">Helm</label>
                        </div>
                        <small class="text-white-50 d-block mt-2">Pilih frame dulu, lalu pilih target APD, lalu simpan.</small>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn" style="background: rgba(34,197,94,0.25); color: #22c55e; border: 1px solid rgba(34,197,94,0.35);">
                        <i class="bi bi-save2 me-1"></i>Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const frameSelect = document.getElementById('targetFrameSelect');
        if (!frameSelect) return;

        const labelOptions = ['masker', 'rompi', 'sepatu', 'earmuff', 'helm'];
        const frameTargets = {
            frame1: @json($frame1Defaults),
            frame2: @json($frame2Defaults),
        };

        const getCheckedLabels = () => labelOptions.filter((label) => {
            const checkbox = document.getElementById('missing_' + label);
            return checkbox && checkbox.checked;
        });

        const applyCheckedLabels = (labels) => {
            labelOptions.forEach((label) => {
                const checkbox = document.getElementById('missing_' + label);
                if (!checkbox) return;
                checkbox.checked = labels.includes(label);
            });
        };

        let previousFrame = frameSelect.value;

        frameSelect.addEventListener('change', function () {
            frameTargets[previousFrame] = getCheckedLabels();
            const nextFrame = frameSelect.value;
            applyCheckedLabels(frameTargets[nextFrame] || []);
            previousFrame = nextFrame;
        });
    });
</script>
@endsection
