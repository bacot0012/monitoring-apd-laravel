<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Monitoring APD</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1f2937;
            line-height: 1.7;
            background: #fafafa;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            border-radius: 8px;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .header p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 13px;
            margin: 4px 0;
        }

        .summary-section {
            margin-bottom: 28px;
        }

        .summary-section h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0c0c0c;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 3px solid #0ea5e9;
            display: inline-block;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .summary-item {
            padding: 14px;
            background: white;
            border-radius: 6px;
            border-left: 4px solid #0ea5e9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .summary-item:nth-child(2) {
            border-left-color: #ef4444;
        }

        .summary-item:nth-child(3) {
            border-left-color: #10b981;
        }

        .summary-item:nth-child(4) {
            border-left-color: #f59e0b;
        }

        .summary-item label {
            display: block;
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 6px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .summary-item strong {
            font-size: 22px;
            font-weight: 700;
            color: #0ea5e9;
            display: block;
        }

        .summary-item:nth-child(2) strong { color: #ef4444; }
        .summary-item:nth-child(3) strong { color: #10b981; }
        .summary-item:nth-child(4) strong { color: #f59e0b; }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .metric-card {
            padding: 16px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .metric-card p {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .metric-card strong {
            font-size: 24px;
            font-weight: 700;
            color: #0284c7;
            display: block;
        }

        .table-section {
            margin-top: 28px;
        }

        .table-section h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0c0c0c;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 3px solid #0ea5e9;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        table thead {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
        }

        table thead th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tbody td {
            padding: 10px 12px;
            font-size: 11px;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        table tbody tr:nth-child(odd) {
            background: #f9fafb;
        }

        table tbody tr:nth-child(even) {
            background: white;
        }

        .footer {
            margin-top: 36px;
            padding: 16px;
            border-top: 2px solid #e5e7eb;
            font-size: 10px;
            color: #9ca3af;
            text-align: center;
            background: #f9fafb;
            border-radius: 4px;
        }

        .violations-section {
            margin-top: 28px;
        }

        .violations-section h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0c0c0c;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 3px solid #0ea5e9;
            display: inline-block;
        }

        .violations-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .violation-card {
            border-radius: 8px;
            overflow: hidden;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .violation-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .violation-media {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }

        .violation-placeholder {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
            font-size: 12px;
            font-weight: 500;
        }

        .violation-meta {
            padding: 12px;
            background: white;
        }

        .violation-meta .timestamp {
            color: #6b7280;
            margin-bottom: 6px;
            font-size: 10px;
            font-weight: 600;
        }

        .violation-meta .labels {
            color: #ef4444;
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
            background: rgba(239, 68, 68, 0.1);
            padding: 4px 8px;
            border-radius: 4px;
            margin-top: 4px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Monitoring APD</h1>
        <p>Ringkasan Hasil Deteksi Personal Protective Equipment (APD)</p>
        <p>Dihasilkan pada {{ $generatedAt }}</p>
    </div>

    <div class="summary-section">
        <h2>Ringkasan Total</h2>
        <div class="summary-grid">
            <div class="summary-item">
                <label>Total Detect</label>
                <strong>{{ $counts['total'] }}</strong>
            </div>
            <div class="summary-item">
                <label>Tanpa APD</label>
                <strong>{{ $counts['noApd'] }}</strong>
            </div>
            <div class="summary-item">
                <label>APD Lengkap</label>
                <strong>{{ $counts['complete'] }}</strong>
            </div>
            <div class="summary-item">
                <label>Alarm</label>
                <strong>{{ $counts['alarm'] }}</strong>
            </div>
        </div>
    </div>

    <div class="summary-section">
        <h2>Metrik Kepatuhan</h2>
        <div class="metrics">
            <div class="metric-card">
                <p>Total Event</p>
                <strong>{{ $totalEvents }}</strong>
            </div>
            <div class="metric-card">
                <p>Tingkat Kepatuhan</p>
                <strong>{{ $complianceRate }}%</strong>
            </div>
            <div class="metric-card">
                <p>Tingkat Pelanggaran</p>
                <strong>{{ $violationRate }}%</strong>
            </div>
        </div>
    </div>

    <div class="table-section">
        <h2>Riwayat Snapshot</h2>
        <table>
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
                @forelse ($history as $entry)
                    <tr>
                        <td>{{ $entry['time'] ?? '-' }}</td>
                        <td>{{ $entry['total'] ?? 0 }}</td>
                        <td>{{ $entry['noApd'] ?? 0 }}</td>
                        <td>{{ $entry['complete'] ?? 0 }}</td>
                        <td>{{ $entry['alarm'] ?? 0 }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">Belum ada histori tersimpan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="page-break"></div>

    <div class="violations-section">
        <h2>Foto Pelanggaran</h2>
        <div class="violations-grid">
            @forelse ($violations as $violation)
                <div class="violation-card">
                    @if(!empty($violation['media_data_uri']) && ($violation['type'] ?? 'image') !== 'video')
                        <img src="{{ $violation['media_data_uri'] }}" alt="Violation photo" class="violation-media">
                    @else
                        <div class="violation-placeholder">
                            {{ ($violation['type'] ?? 'image') === 'video' ? 'Video tidak disematkan di PDF' : 'Gambar tidak tersedia' }}
                        </div>
                    @endif
                    <div class="violation-meta">
                        <div class="timestamp">{{ $violation['timestamp'] ?? '-' }}</div>
                        <div class="labels">
                            {{ !empty($violation['detected_labels']) ? implode(', ', $violation['detected_labels']) : '-' }}
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align:center; color:#999; padding:20px 0;">
                    Belum ada foto pelanggaran tersimpan.
                </div>
            @endforelse
        </div>
    </div>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh Sistem Monitoring APD YOLO</p>
    </div>
</body>
</html>
