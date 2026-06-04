@extends('layout')

@section('title', 'Laporan - APD Monitoring')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0 text-white"><i class="bi bi-file-earmark-text me-2"></i>Halaman Laporan</h1>
            <p class="text-white-50">Ringkasan hasil deteksi APD, ekspor dan unduh laporan.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-dark text-white h-100">
                <div class="card-body">
                    <h5 class="card-title">Ekspor Laporan</h5>
                    <p class="card-text text-white-50">Unduh laporan dalam format PDF atau Excel.</p>
                    <a href="/report/export-pdf" class="btn btn-outline-light btn-sm me-2"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
                    <a href="/report/export-excel" class="btn btn-outline-light btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel</a>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card bg-dark text-white h-100">
                <div class="card-body">
                    <h5 class="card-title">Distribusi APD</h5>
                    <p class="text-white-50">Grafik ringkasan APD (data akan diisi dari backend/report API).</p>
                    <canvas id="laporanPieChart" height="160"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h5 class="card-title">Catatan</h5>
                    <p class="text-white-50">Jika Anda ingin menampilkan data ringkasan otomatis, sambungkan endpoint API yang menyediakan statistik (mis. `/api/report-summary`) atau gunakan controller `DashboardHistoryController@report`.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    @parent
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Placeholder pie chart with sample values. Replace fetch to backend when available.
        const ctx = document.getElementById('laporanPieChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['APD Lengkap','Tanpa APD','Alarm'],
                    datasets: [{
                        data: [12, 4, 2],
                        backgroundColor: ['#22c55e','#ef4444','#fbbf24']
                    }]
                },
                options: { responsive: true, plugins: { legend: { labels: { color: 'white' } } } }
            });
        }
    </script>
@endsection
