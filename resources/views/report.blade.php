@extends('layout')

@section('title', 'Laporan Dashboard')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/report.css') }}">
@endsection

@section('content')
@php
    $historyState = $historyState ?? [];
    $counts = $historyState['counts'] ?? ($counts ?? ['total' => 0, 'noApd' => 0, 'complete' => 0, 'alarm' => 0]);
    $history = $historyState['chartHistory'] ?? ($history ?? []);
    $dbSummary = $dbSummary ?? [
        'today_tanpa_apd' => 0,
        'today_lengkap' => 0,
        'total_tanpa_apd' => 0,
        'total_lengkap' => 0,
    ];

    $violationRate = $violationRate ?? 0;
    $complianceRate = $complianceRate ?? 0;
    $totalEvents = $totalEvents ?? ($counts['total'] ?? 0);
    $violations = $violations ?? [];
    $historyState['updated_at'] = $historyState['updated_at'] ?? null;
@endphp

<div class="report-shell">
    <section class="report-hero">
        <div>
            <p class="eyebrow">Laporan Monitoring</p>
            <h1>Ringkasan histori deteksi APD</h1>
            <p class="hero-copy">Halaman ini menampilkan total akumulasi, tingkat kepatuhan, distribusi pelanggaran, dan riwayat snapshot dari dashboard yang sudah tersimpan di backend.</p>
        </div>
        <div class="hero-meta">
            <span>Terakhir diperbarui</span>
            <strong>{{ $historyState['updated_at'] ?: '-' }}</strong>
            <a href="{{ route('dashboard') }}" class="hero-link">Kembali ke Dashboard</a>
        </div>
    </section>

    <section class="report-stats">
        <article class="report-stat-card accent-cyan">
            <span>Total Detect</span>
            <strong>{{ $counts['total'] }}</strong>
            <small>Total akumulasi objek terdeteksi</small>
        </article>
        <article class="report-stat-card accent-red">
            <span>Tanpa APD</span>
            <strong>{{ $counts['noApd'] }}</strong>
            <small>{{ $violationRate }}% dari total event</small>
        </article>
        <article class="report-stat-card accent-green">
            <span>APD Lengkap</span>
            <strong>{{ $counts['complete'] }}</strong>
            <small>{{ $complianceRate }}% tingkat kepatuhan</small>
        </article>
        <article class="report-stat-card accent-amber">
            <span>Alarm</span>
            <strong>{{ $counts['alarm'] }}</strong>
            <small>{{ $totalEvents }} total event tercatat</small>
        </article>
    </section>

    <section class="report-stats">
        <article class="report-stat-card accent-red">
            <span>DB Hari Ini Tanpa APD</span>
            <strong>{{ $dbSummary['today_tanpa_apd'] }}</strong>
            <small>Data dari tabel detection_results</small>
        </article>
        <article class="report-stat-card accent-green">
            <span>DB Hari Ini Lengkap</span>
            <strong>{{ $dbSummary['today_lengkap'] }}</strong>
            <small>Data dari tabel detection_results</small>
        </article>
        <article class="report-stat-card accent-red">
            <span>DB Total Tanpa APD</span>
            <strong>{{ $dbSummary['total_tanpa_apd'] }}</strong>
            <small>Akumulasi keseluruhan</small>
        </article>
        <article class="report-stat-card accent-green">
            <span>DB Total Lengkap</span>
            <strong>{{ $dbSummary['total_lengkap'] }}</strong>
            <small>Akumulasi keseluruhan</small>
        </article>
    </section>

    <section class="report-filters">
        <div class="filter-container">
            <div class="filter-group">
                <label for="filterStartDate">Dari tanggal</label>
                <input type="date" id="filterStartDate" class="filter-input" />
            </div>
            <div class="filter-group">
                <label for="filterEndDate">Hingga tanggal</label>
                <input type="date" id="filterEndDate" class="filter-input" />
            </div>
            <button id="filterApplyBtn" class="filter-button">Terapkan Filter</button>
            <button id="filterResetBtn" class="filter-button filter-reset">Hapus Filter</button>
            <button id="exportPdfBtn" class="filter-button filter-export" title="Export laporan sebagai PDF">📄 PDF</button>
            <button id="exportExcelBtn" class="filter-button filter-export" title="Export laporan sebagai Excel">📊 Excel</button>
        </div>
        <div id="filterStatus" class="filter-status"></div>
    </section>

    <section class="report-grid">
        <article class="report-panel wide-panel">
            <div class="panel-head">
                <div>
                    <p class="panel-label">Trend</p>
                    <h2>Grafik histori</h2>
                </div>
                <small id="chartSnapshotCount">{{ count($history) }} snapshot tersimpan</small>
            </div>
            <canvas id="reportLineChart" width="960" height="320"></canvas>
            <div class="panel-legend">
                <span><i class="dot dot-total"></i>Total</span>
                <span><i class="dot dot-noapd"></i>Tanpa APD</span>
                <span><i class="dot dot-complete"></i>Lengkap</span>
                <span><i class="dot dot-alarm"></i>Alarm</span>
            </div>
        </article>

        <article class="report-panel donut-panel">
            <div class="panel-head">
                <div>
                    <p class="panel-label">Distribusi</p>
                    <h2>Komposisi status</h2>
                </div>
                <small>Snapshot terakhir</small>
            </div>
            <canvas id="reportDonutChart" width="280" height="280"></canvas>
            <div class="mini-metrics">
                <div>
                    <span>Total event</span>
                    <strong>{{ $totalEvents }}</strong>
                </div>
                <div>
                    <span>Kepatuhan</span>
                    <strong>{{ $complianceRate }}%</strong>
                </div>
                <div>
                    <span>Pelanggaran</span>
                    <strong>{{ $violationRate }}%</strong>
                </div>
            </div>
        </article>
    </section>

    <section class="report-panel table-panel">
        <div class="panel-head">
            <div>
                <p class="panel-label">Riwayat</p>
                <h2>Snapshot tersimpan</h2>
            </div>
            <small>Maksimal 24 titik histori</small>
        </div>
        <div class="table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Total</th>
                        <th>Tanpa APD</th>
                        <th>Lengkap</th>
                        <th>Alarm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (array_reverse($history) as $entry)
                        <tr>
                            <td>{{ $entry['time'] ?? '-' }}</td>
                            <td>{{ $entry['total'] ?? 0 }}</td>
                            <td>{{ $entry['noApd'] ?? 0 }}</td>
                            <td>{{ $entry['complete'] ?? 0 }}</td>
                            <td>{{ $entry['alarm'] ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">Belum ada histori tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="report-panel violations-panel">
        <div class="panel-head">
            <div>
                <p class="panel-label">Pelanggaran</p>
                <h2>Foto pelanggaran APD</h2>
            </div>
            <small id="violationsCount">{{ count($violations) }} foto pelanggaran</small>
        </div>
        <div class="violations-grid">
            @forelse ($violations as $violation)
                <div class="violation-card">
                            <div class="violation-image">
                                @php
                                    $imgSrc = $violation['media_url'] ?? '';
                                @endphp
                                @if($imgSrc)
                                    <img src="{{ $imgSrc }}" alt="Violation photo" loading="lazy" />
                                @else
                                    <div class="no-image">No image</div>
                                @endif
                            </div>
                    <div class="violation-info">
                        <div class="violation-time">
                            <small>{{ $violation['timestamp'] ?? '-' }}</small>
                        </div>
                        <div class="violation-labels">
                            @if (!empty($violation['detected_labels']))
                                <span class="violation-label">{{ implode(', ', $violation['detected_labels']) }}</span>
                            @else
                                <span class="violation-label">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-violations">
                    <p>Belum ada foto pelanggaran tersimpan.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="report-panel gallery-panel">
        <div class="panel-head">
            <div>
                <p class="panel-label">Galeri</p>
                <h2>Gambar Monitoring APD</h2>
            </div>
            <small>{{ count($violations) }} gambar tersedia</small>
        </div>
        <div class="gallery-grid">
            @forelse ($violations as $violation)
                <div class="gallery-item">
                    @if(($violation['type'] ?? 'image') === 'video')
                        <video controls preload="metadata" class="gallery-media">
                            <source src="{{ $violation['media_url'] }}" type="video/mp4">
                            <source src="{{ $violation['media_url'] }}" type="video/webm">
                            <source src="{{ $violation['media_url'] }}" type="video/avi">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    @else
                        @php
                            $imgSrc = $violation['media_url'] ?? '';
                        @endphp
                        @if($imgSrc)
                            <img src="{{ $imgSrc }}" alt="Monitoring image" loading="lazy" class="gallery-media" />
                        @else
                            <div class="no-image gallery-media">No image</div>
                        @endif
                    @endif
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <span class="gallery-time">{{ $violation['timestamp'] ?? '-' }}</span>
                            @if (!empty($violation['detected_labels']))
                                <span class="gallery-labels">{{ implode(', ', $violation['detected_labels']) }}</span>
                            @endif
                            @if(($violation['type'] ?? 'image') === 'video')
                                <span class="gallery-type">🎥 Video</span>
                            @else
                                <span class="gallery-type">📷 Gambar</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-gallery">
                    <p>Belum ada media monitoring tersimpan.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    const reportHistory = @json($history);
    const reportCounts = @json($counts);
    let filteredHistory = [...reportHistory];

    function parseDateTime(dateString) {
        if (!dateString) return null;
        try {
            // dateString format: "2026-03-26 14:30:45" from ISO format
            const date = new Date(dateString);
            return date;
        } catch {
            return null;
        }
    }

    function applyDateFilter() {
        const startInput = document.getElementById('filterStartDate').value;
        const endInput = document.getElementById('filterEndDate').value;
        const statusDiv = document.getElementById('filterStatus');

        if (!startInput && !endInput) {
            filteredHistory = [...reportHistory];
            statusDiv.textContent = '';
            statusDiv.style.display = 'none';
        } else {
            const startDate = startInput ? new Date(startInput) : new Date('1970-01-01');
            const endDate = endInput ? new Date(endInput) : new Date('2099-12-31');
            
            // Set end date to end of day
            endDate.setHours(23, 59, 59, 999);

            filteredHistory = reportHistory.filter((entry) => {
                const entryDate = parseDateTime(entry.time);
                if (!entryDate) return false;
                return entryDate >= startDate && entryDate <= endDate;
            });

            const count = filteredHistory.length;
            statusDiv.textContent = `Filter diterapkan: ${count} snapshot dari rentang dipilih`;
            statusDiv.style.display = 'block';
        }

        updateChartCounts();
        renderReportLineChart();
        renderReportDonutChart();
    }

    function updateChartCounts() {
        const snapshotCount = document.getElementById('chartSnapshotCount');
        if (snapshotCount) {
            snapshotCount.textContent = `${filteredHistory.length} snapshot tersimpan`;
        }
    }

    function resetDateFilter() {
        document.getElementById('filterStartDate').value = '';
        document.getElementById('filterEndDate').value = '';
        const statusDiv = document.getElementById('filterStatus');
        statusDiv.textContent = '';
        statusDiv.style.display = 'none';
        applyDateFilter();
    }

    const _applyBtn = document.getElementById('filterApplyBtn');
    if (_applyBtn) _applyBtn.addEventListener('click', applyDateFilter);
    const _resetBtn = document.getElementById('filterResetBtn');
    if (_resetBtn) _resetBtn.addEventListener('click', resetDateFilter);

    const _exportPdfBtn = document.getElementById('exportPdfBtn');
    if (_exportPdfBtn) _exportPdfBtn.addEventListener('click', function() {
        const startDate = document.getElementById('filterStartDate').value;
        const endDate = document.getElementById('filterEndDate').value;
        let url = '{{ route("report.export-pdf") }}';
        if (startDate) url += '?start_date=' + encodeURIComponent(startDate);
        if (endDate) url += (startDate ? '&' : '?') + 'end_date=' + encodeURIComponent(endDate);
        window.location.href = url;
    });
    const _exportExcelBtn = document.getElementById('exportExcelBtn');
    if (_exportExcelBtn) _exportExcelBtn.addEventListener('click', function() {
        const startDate = document.getElementById('filterStartDate').value;
        const endDate = document.getElementById('filterEndDate').value;
        let url = '{{ route("report.export-excel") }}';
        if (startDate) url += '?start_date=' + encodeURIComponent(startDate);
        if (endDate) url += (startDate ? '&' : '?') + 'end_date=' + encodeURIComponent(endDate);
        window.location.href = url;
    });

    function renderReportLineChart() {
        const canvas = document.getElementById('reportLineChart');
        if (!canvas) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const width = canvas.width;
        const height = canvas.height;
        const padding = { top: 20, right: 16, bottom: 30, left: 38 };

        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = '#07101d';
        ctx.fillRect(0, 0, width, height);

        const normalized = Array.isArray(filteredHistory) ? filteredHistory : [];
        const maxValue = Math.max(1, ...normalized.map((point) => Math.max(point.total || 0, point.noApd || 0, point.complete || 0, point.alarm || 0)));
        const plotWidth = width - padding.left - padding.right;
        const plotHeight = height - padding.top - padding.bottom;

        ctx.strokeStyle = 'rgba(148,163,184,0.18)';
        for (let i = 0; i <= 4; i++) {
            const y = padding.top + (plotHeight * i) / 4;
            ctx.beginPath();
            ctx.moveTo(padding.left, y);
            ctx.lineTo(width - padding.right, y);
            ctx.stroke();
        }

        ctx.fillStyle = 'rgba(148,163,184,0.85)';
        ctx.font = '11px monospace';
        ctx.textAlign = 'right';
        ctx.textBaseline = 'middle';
        for (let i = 0; i <= 4; i++) {
            const label = Math.round(maxValue - (maxValue * i) / 4);
            const y = padding.top + (plotHeight * i) / 4;
            ctx.fillText(String(label), padding.left - 6, y);
        }

        if (normalized.length < 2) {
            ctx.fillStyle = '#94a3b8';
            ctx.font = '12px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('Belum cukup data untuk grafik laporan.', width / 2, height / 2);
            return;
        }

        const xFor = (index) => padding.left + (plotWidth * index) / (normalized.length - 1);
        const yFor = (value) => padding.top + plotHeight - (value / maxValue) * plotHeight;

        const drawSeries = (key, color) => {
            ctx.beginPath();
            ctx.strokeStyle = color;
            ctx.lineWidth = 2.5;
            normalized.forEach((point, index) => {
                const x = xFor(index);
                const y = yFor(Number(point[key] || 0));
                if (index === 0) {
                    ctx.moveTo(x, y);
                } else {
                    ctx.lineTo(x, y);
                }
            });
            ctx.stroke();
        };

        drawSeries('total', '#67e8f9');
        drawSeries('noApd', '#f87171');
        drawSeries('complete', '#34d399');
        drawSeries('alarm', '#fbbf24');

        ctx.strokeStyle = 'rgba(148,163,184,0.35)';
        ctx.beginPath();
        ctx.moveTo(padding.left, padding.top);
        ctx.lineTo(padding.left, height - padding.bottom);
        ctx.lineTo(width - padding.right, height - padding.bottom);
        ctx.stroke();
    }

    function renderReportDonutChart() {
        const canvas = document.getElementById('reportDonutChart');
        if (!canvas) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const width = canvas.width;
        const height = canvas.height;
        const centerX = width / 2;
        const centerY = height / 2;
        const radius = Math.min(width, height) * 0.34;
        const innerRadius = radius * 0.62;
        
        // Calculate totals from filtered history
        let totalNoApd = 0, totalComplete = 0, totalAlarm = 0;
        filteredHistory.forEach((entry) => {
            totalNoApd += Number(entry.noApd || 0);
            totalComplete += Number(entry.complete || 0);
            totalAlarm += Number(entry.alarm || 0);
        });
        
        const totalValue = totalNoApd + totalComplete + totalAlarm;
        const segments = [
            { value: totalNoApd, color: '#f87171' },
            { value: totalComplete, color: '#34d399' },
            { value: totalAlarm, color: '#fbbf24' }
        ];

        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = '#07101d';
        ctx.fillRect(0, 0, width, height);

        if (totalValue <= 0) {
            ctx.beginPath();
            ctx.strokeStyle = 'rgba(148,163,184,0.25)';
            ctx.lineWidth = radius - innerRadius;
            ctx.arc(centerX, centerY, (radius + innerRadius) / 2, 0, Math.PI * 2);
            ctx.stroke();
            ctx.fillStyle = '#94a3b8';
            ctx.font = '12px Arial';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('Belum ada data', centerX, centerY);
            return;
        }

        let startAngle = -Math.PI / 2;
        segments.forEach((segment) => {
            if (segment.value <= 0) {
                return;
            }

            const angle = (segment.value / totalValue) * Math.PI * 2;
            ctx.beginPath();
            ctx.strokeStyle = segment.color;
            ctx.lineWidth = radius - innerRadius;
            ctx.arc(centerX, centerY, (radius + innerRadius) / 2, startAngle, startAngle + angle);
            ctx.stroke();
            startAngle += angle;
        });

        ctx.beginPath();
        ctx.fillStyle = '#0f172a';
        ctx.arc(centerX, centerY, innerRadius - 4, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#94a3b8';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Total Event', centerX, centerY - 16);
        ctx.fillStyle = '#f8fafc';
        ctx.font = '700 30px Arial';
        ctx.fillText(String(totalValue), centerX, centerY + 10);
    }

    renderReportLineChart();
    renderReportDonutChart();
</script>
@endsection
