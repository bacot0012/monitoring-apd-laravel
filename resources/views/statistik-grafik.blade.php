@extends('layout')

@section('title', 'Statistik Grafik Line & Pie - APD Monitoring')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-3"><i class="bi bi-bar-chart-line me-2"></i>Statistik Grafik Line & Pie</h1>
            <p class="text-white">Halaman khusus menampilkan grafik line dan pie statistik APD.</p>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card bg-dark text-white shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Grafik Line Jumlah Tidak Lengkap / Tidak Memakai APD</h5>
                </div>
                <div class="card-body">
                    <canvas id="notCompleteLineChart" style="max-width:100%; height:340px !important; width:100% !important;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card bg-dark text-white shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Pie Chart Perbandingan Tidak Lengkap vs Lengkap</h5>
                </div>
                <div class="card-body">
                    <canvas id="notCompletePieChart" style="max-width:100%; height:340px !important; width:100% !important;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data dummy line chart
const notCompleteLabels = ['07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00'];
const notCompleteData = [2, 3, 5, 4, 6, 7, 5];
const notWearingData = [1, 2, 2, 3, 2, 3, 4];

const notCompleteLineCtx = document.getElementById('notCompleteLineChart').getContext('2d');
const notCompleteLineChart = new Chart(notCompleteLineCtx, {
    type: 'line',
    data: {
        labels: notCompleteLabels,
        datasets: [
            {
                label: 'Tidak Lengkap',
                data: notCompleteData,
                borderColor: 'rgba(255, 193, 7, 1)',
                backgroundColor: 'rgba(255, 193, 7, 0.2)',
                tension: 0.3,
                fill: true
            },
            {
                label: 'Tidak Memakai APD',
                data: notWearingData,
                borderColor: 'rgba(220, 53, 69, 1)',
                backgroundColor: 'rgba(220, 53, 69, 0.2)',
                tension: 0.3,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#fff' } },
            title: { display: false }
        },
        scales: {
            x: { ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
            y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } }
        }
    }
});

// Data dummy pie chart
const pieLabels = ['Tidak Lengkap', 'Lengkap'];
const pieData = [28, 72];
const notCompletePieCtx = document.getElementById('notCompletePieChart').getContext('2d');
const notCompletePieChart = new Chart(notCompletePieCtx, {
    type: 'pie',
    data: {
        labels: pieLabels,
        datasets: [
            {
                data: pieData,
                backgroundColor: [
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(40, 167, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 193, 7, 1)',
                    'rgba(40, 167, 69, 1)'
                ],
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#fff' } },
            title: { display: false }
        }
    }
});
</script>
@endsection
