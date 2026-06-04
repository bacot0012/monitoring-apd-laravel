@extends('layout')

@section('title', 'Violations - APD Monitoring')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i>
                APD Violations
            </h1>
            <p class="text-muted">Semua rekaman pelanggaran APD (Alat Pelindung Diri)</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="card bg-dark text-white border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Catatan Pelanggaran</h5>
                    <span class="badge bg-danger">{{ count($violations) }} total</span>
                </div>
                <div class="card-body">
                    @if(session('status'))
                        <div class="alert alert-success mb-3">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(count($violations) > 0)
                        <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3">
                            @foreach($violations as $violation)
                                <div class="col">
                                    <div class="card h-100 bg-secondary bg-opacity-25 text-white border border-light border-opacity-10">
                                        <div class="card-body d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge {{ ($violation['type'] ?? 'image') === 'video' ? 'bg-primary' : 'bg-danger' }} text-uppercase">
                                                    {{ $violation['type'] ?? 'image' }}
                                                </span>
                                                <small class="text-light text-opacity-75">{{ $violation['timestamp'] ?? 'N/A' }}</small>
                                            </div>

                                            <div class="mb-3">
                                                @if(!empty($violation['media_url']))
                                                    @if(($violation['type'] ?? 'image') === 'video')
                                                        <video controls preload="metadata" style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.15); background: #111;">
                                                            <source src="{{ $violation['media_url'] }}">
                                                        </video>
                                                    @else
                                                        <a href="{{ $violation['media_url'] }}" target="_blank" title="Buka gambar ukuran penuh">
                                                            <img src="{{ $violation['media_url'] }}"
                                                                 alt="Violation Image"
                                                                 loading="lazy"
                                                                 style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255,255,255,0.15);">
                                                        </a>
                                                    @endif
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center rounded" style="height: 220px; border: 1px dashed rgba(255,255,255,0.2);">
                                                        <span class="text-muted">Media tidak tersedia</span>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="mb-3">
                                                <small class="text-light text-opacity-75 d-block mb-1">Label Terdeteksi</small>
                                                @if(!empty($violation['detected_labels']))
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach($violation['detected_labels'] as $label)
                                                            <span class="badge bg-light text-dark">{{ $label }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>

                                            <div class="mt-auto">
                                                <div class="d-flex gap-2">
                                                    @if(!empty($violation['media_url']))
                                                        <a href="{{ $violation['media_url'] }}" target="_blank" class="btn btn-sm btn-outline-info flex-fill">
                                                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                                        </a>
                                                    @endif

                                                    @if(!empty($violation['filename']))
                                                        <form method="POST" action="{{ route('violations.destroy', ['filename' => $violation['filename']]) }}" class="flex-fill">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger w-100"
                                                                    onclick="return confirm('Hapus media pelanggaran ini?')">
                                                                <i class="bi bi-trash me-1"></i>Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada pelanggaran tercatat.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
