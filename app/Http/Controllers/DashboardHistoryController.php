<?php

namespace App\Http\Controllers;

use App\Models\DetectionResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardHistoryController extends Controller
{
    private const HISTORY_LIMIT = 24;

    public function report()
    {
        $state = $this->readState();
        $counts = $state['counts'];
        $totalEvents = (int) ($counts['noApd'] + $counts['complete'] + $counts['alarm']);
        $complianceRate = $totalEvents > 0 ? round(($counts['complete'] / $totalEvents) * 100, 1) : 0;
        $violationRate = $totalEvents > 0 ? round(($counts['noApd'] / $totalEvents) * 100, 1) : 0;

        return view('report', [
            'historyState' => $state,
            'totalEvents' => $totalEvents,
            'complianceRate' => $complianceRate,
            'violationRate' => $violationRate,
            'violations' => $this->loadViolations(),
            'dbSummary' => $this->getDbSummary(),
        ]);
    }

    public function show()
    {
        return response()->json($this->readState());
    }

    public function store(Request $request)
    {
        return response()->json($this->readState());
    }

    public function exportPdf(Request $request)
    {
        try {
            $state = $this->readState();
            $history = $this->buildDbChartHistory($request->query('start_date'), $request->query('end_date'), null);

            if (empty($history)) {
                $history = $state['chartHistory'];
            }

            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');
            if ($startDate || $endDate) {
                $history = $this->filterHistoryByDateRange($history, $startDate, $endDate);
            }

            $counts = $state['counts'];
            $totalEvents = (int) ($counts['noApd'] + $counts['complete'] + $counts['alarm']);
            $complianceRate = $totalEvents > 0 ? round(($counts['complete'] / $totalEvents) * 100, 1) : 0;
            $violationRate = $totalEvents > 0 ? round(($counts['noApd'] / $totalEvents) * 100, 1) : 0;

            $violations = [];
            try {
                $violations = $this->loadViolations(true);
            } catch (\Throwable $e) {
                \Log::warning('Failed to load violations for PDF: ' . $e->getMessage());
            }

            $html = view('exports.report_pdf', [
                'history' => $history,
                'counts' => $counts,
                'totalEvents' => $totalEvents,
                'complianceRate' => $complianceRate,
                'violationRate' => $violationRate,
                'generatedAt' => now()->format('Y-m-d H:i:s'),
                'violations' => $violations,
            ])->render();

            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4', 'portrait')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('margin-top', 10)
                ->setOption('margin-bottom', 10)
                ->setOption('margin-left', 10)
                ->setOption('margin-right', 10);

            return $pdf->download('laporan-apd-' . now()->format('Y-m-d-His') . '.pdf');
        } catch (\Throwable $e) {
            \Log::error('PDF export failed: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'error' => 'Gagal membuat PDF',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $state = $this->readState();
        $history = $this->buildDbChartHistory($request->query('start_date'), $request->query('end_date'), null);

        if (empty($history)) {
            $history = $state['chartHistory'];
        }

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        if ($startDate || $endDate) {
            $history = $this->filterHistoryByDateRange($history, $startDate, $endDate);
        }

        $data = [];
        
        // ===== HEADER SECTION =====
        $data[] = ['LAPORAN MONITORING APD'];
        $data[] = ['PT Perkebunan Nusantara VIII (Persero)'];
        $data[] = [];
        $data[] = ['Tanggal Laporan', now()->format('d/m/Y H:i:s')];
        if ($startDate && $endDate) {
            $data[] = ['Periode', $startDate . ' s/d ' . $endDate];
        } elseif ($startDate) {
            $data[] = ['Periode Dari', $startDate];
        } elseif ($endDate) {
            $data[] = ['Periode Hingga', $endDate];
        }
        $data[] = [];

        // ===== OVERALL SUMMARY =====
        $counts = $state['counts'];
        $totalEvents = (int) ($counts['noApd'] + $counts['complete'] + $counts['alarm']);
        $complianceRate = $totalEvents > 0 ? round(($counts['complete'] / $totalEvents) * 100, 1) : 0;
        $violationRate = $totalEvents > 0 ? round(($counts['noApd'] / $totalEvents) * 100, 1) : 0;

        $data[] = ['RINGKASAN KESELURUHAN'];
        $data[] = [];
        $data[] = ['Metrik', 'Jumlah', 'Persentase'];
        $data[] = ['Total Deteksi', $counts['total'] ?? 0, ''];
        $data[] = ['Tanpa APD (Pelanggaran)', $counts['noApd'] ?? 0, $violationRate . '%'];
        $data[] = ['APD Lengkap (Sesuai)', $counts['complete'] ?? 0, $complianceRate . '%'];
        $data[] = ['Alarm', $counts['alarm'] ?? 0, ''];
        $data[] = ['Total Event', $totalEvents, ''];
        $data[] = [];

        // ===== DATABASE SUMMARY =====
        $dbSummary = $this->getDbSummary();
        $data[] = ['RINGKASAN DATABASE'];
        $data[] = [];
        $data[] = ['Kategori', 'Hari Ini', 'Total Akumulasi'];
        $data[] = ['Tanpa APD', $dbSummary['today_tanpa_apd'] ?? 0, $dbSummary['total_tanpa_apd'] ?? 0];
        $data[] = ['APD Lengkap', $dbSummary['today_lengkap'] ?? 0, $dbSummary['total_lengkap'] ?? 0];
        $data[] = [];

        // ===== HISTORY DATA =====
        $data[] = ['RIWAYAT SNAPSHOT (' . count($history) . ' data)'];
        $data[] = [];
        $data[] = ['Waktu', 'Total', 'Tanpa APD', 'APD Lengkap', 'Alarm'];
        foreach ($history as $entry) {
            $data[] = [
                $entry['time'] ?? '-',
                $entry['total'] ?? 0,
                $entry['noApd'] ?? 0,
                $entry['complete'] ?? 0,
                $entry['alarm'] ?? 0,
            ];
        }
        $data[] = [];

        // ===== VIOLATIONS DATA =====
        $violations = $this->loadViolations();
        if (!empty($violations)) {
            $data[] = ['DAFTAR PELANGGARAN APD'];
            $data[] = [];
            $data[] = ['No', 'Waktu Deteksi', 'Label Terdeteksi', 'Nama File'];
            $no = 1;
            foreach ($violations as $violation) {
                $labels = !empty($violation['detected_labels']) 
                    ? implode('; ', $violation['detected_labels']) 
                    : '-';
                $filename = basename($violation['media_url'] ?? '');
                $data[] = [
                    $no++,
                    $violation['timestamp'] ?? '-',
                    $labels,
                    $filename,
                ];
            }
            $data[] = [];
        }

        // ===== FOOTER =====
        $data[] = ['Catatan: Laporan ini dihasilkan secara otomatis dari sistem monitoring APD'];
        $data[] = ['Untuk informasi lebih lanjut, silakan hubungi tim monitoring'];

        // Generate CSV response
        $csv = fopen('php://memory', 'r+');
        foreach ($data as $row) {
            fputcsv($csv, $row, ',', '"');
        }
        rewind($csv);
        $csvContent = stream_get_contents($csv);
        fclose($csv);
        
        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=laporan-apd-' . now()->format('Y-m-d-His') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    private function filterHistoryByDateRange(array $history, ?string $startDate, ?string $endDate): array
    {
        $start = $startDate ? new \DateTime($startDate) : new \DateTime('1970-01-01');
        $end = $endDate ? new \DateTime($endDate) : new \DateTime('2099-12-31');
        $end->setTime(23, 59, 59);

        return array_values(array_filter($history, function ($entry) use ($start, $end) {
            try {
                $entryDate = new \DateTime($entry['time'] ?? '');
                return $entryDate >= $start && $entryDate <= $end;
            } catch (\Exception $e) {
                return false;
            }
        }));
    }

    private function readState(): array
    {
        try {
            $counts = DetectionResult::query()
                ->selectRaw('COALESCE(SUM(detected_total), 0) as total')
                ->selectRaw('COALESCE(SUM(missing_count), 0) as noApd')
                ->selectRaw('COALESCE(SUM(GREATEST(detected_total - missing_count, 0)), 0) as complete')
                ->selectRaw('COALESCE(SUM(CASE WHEN alarm = 1 THEN 1 ELSE 0 END), 0) as alarm')
                ->first();

            return [
                'counts' => [
                    'total' => (int) ($counts->total ?? 0),
                    'noApd' => (int) ($counts->noApd ?? 0),
                    'complete' => (int) ($counts->complete ?? 0),
                    'alarm' => (int) ($counts->alarm ?? 0),
                ],
                'chartHistory' => $this->buildDbChartHistory(),
                'updated_at' => DetectionResult::max('captured_at') ? (string) DetectionResult::max('captured_at') : null,
            ];
        } catch (\Throwable $e) {
            \Log::warning('Failed to read dashboard history from database: ' . $e->getMessage());

            return [
                'counts' => [
                    'total' => 0,
                    'noApd' => 0,
                    'complete' => 0,
                    'alarm' => 0,
                ],
                'chartHistory' => [],
                'updated_at' => null,
            ];
        }
    }

    private function loadViolations(bool $forPdf = false): array
    {
        $results = DetectionResult::where('status', 'tanpa_apd')
            ->whereNotNull('photo_path')
            ->orderByDesc('captured_at')
            ->limit(100)
            ->get();

        $violations = [];

        foreach ($results as $result) {
            $filename = basename($result->photo_path ?? '');
            if ($filename === '') {
                continue;
            }

            if (!Storage::disk('public')->exists('detections/tanpa_apd/' . $filename)) {
                continue;
            }

            $labels = [];
            if (!empty($result->detected_labels)) {
                $labels = is_array($result->detected_labels)
                    ? $result->detected_labels
                    : json_decode($result->detected_labels, true) ?? [];
            }

            $mediaUrl = asset('storage/detections/tanpa_apd/' . $filename);
            $dataUri = null;
            
            if ($forPdf) {
                try {
                    $path = Storage::disk('public')->path('detections/tanpa_apd/' . $filename);
                    if (file_exists($path)) {
                        $data = file_get_contents($path);
                        if ($data !== false) {
                            $base64 = base64_encode($data);
                            // Detect MIME type reliably
                            $mime = 'image/jpeg';
                            if (function_exists('finfo_file')) {
                                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                $detected = finfo_file($finfo, $path);
                                finfo_close($finfo);
                                if ($detected) {
                                    $mime = $detected;
                                }
                            } elseif (function_exists('mime_content_type')) {
                                $detected = mime_content_type($path);
                                if ($detected) {
                                    $mime = $detected;
                                }
                            } else {
                                // Fallback: detect by file extension
                                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                $mimeMap = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];
                                $mime = $mimeMap[$ext] ?? 'image/jpeg';
                            }
                            $dataUri = 'data:' . $mime . ';base64,' . $base64;
                        }
                    }
                } catch (\Throwable $e) {
                    \Log::warning('Failed to generate data URI for PDF: ' . $e->getMessage());
                }
            }

            $violations[] = [
                'timestamp' => $result->captured_at?->format('Y-m-d H:i:s') ?? '-',
                'filename' => $filename,
                'detected_labels' => $labels,
                'media_url' => $mediaUrl,
                'media_data_uri' => $dataUri,
                'type' => 'image',
            ];
        }

        return $violations;
    }

    private function getDbSummary(): array
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        return [
            'today_tanpa_apd' => DetectionResult::where('status', 'tanpa_apd')
                ->whereBetween('captured_at', [$todayStart, $todayEnd])
                ->count(),
            'today_lengkap' => DetectionResult::where('status', 'lengkap')
                ->whereBetween('captured_at', [$todayStart, $todayEnd])
                ->count(),
            'total_tanpa_apd' => DetectionResult::where('status', 'tanpa_apd')->count(),
            'total_lengkap' => DetectionResult::where('status', 'lengkap')->count(),
        ];
    }

    private function buildDbChartHistory(?string $startDate = null, ?string $endDate = null, ?int $limit = self::HISTORY_LIMIT): array
    {
        try {
            $query = DetectionResult::query();

            if ($startDate || $endDate) {
                $start = $startDate ? now()->parse($startDate)->startOfDay() : now()->subYears(10);
                $end = $endDate ? now()->parse($endDate)->endOfDay() : now();
                $query->whereBetween('captured_at', [$start, $end]);
            }

            $query->selectRaw("DATE_FORMAT(captured_at, '%Y-%m-%d %H:00:00') as time")
                ->selectRaw('SUM(detected_total) as total')
                ->selectRaw('SUM(missing_count) as noApd')
                ->selectRaw('SUM(GREATEST(detected_total - missing_count, 0)) as complete')
                ->selectRaw('SUM(CASE WHEN alarm = 1 THEN 1 ELSE 0 END) as alarm')
                ->groupBy('time');

            $rows = $limit !== null && $limit > 0
                ? $query->orderByDesc('time')->limit($limit)->get()->reverse()->values()
                : $query->orderBy('time')->get();

            return $rows->map(function ($row) {
                return [
                    'time' => (string) $row->time,
                    'total' => (int) $row->total,
                    'noApd' => (int) $row->noApd,
                    'complete' => (int) $row->complete,
                    'alarm' => (int) $row->alarm,
                ];
            })->toArray();
        } catch (\Throwable $e) {
            \Log::warning('Failed to build chart history: ' . $e->getMessage());

            return [];
        }
    }
}