<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ViolationsController extends Controller
{
    /**
     * Display a listing of violations.
     */
    public function index()
    {
        $violations = [];

        if (Storage::exists('violations.json')) {
            $raw = json_decode(Storage::get('violations.json'), true) ?? [];
            $violations = array_map(function ($v) {
                $filename = $v['filename'] ?? '';
                return array_merge($v, [
                    'media_url' => $filename !== ''
                        ? asset('storage/detections/tanpa_apd/' . $filename)
                        : null,
                    'type'      => $v['type'] ?? 'image',
                ]);
            }, array_reverse($raw));
        }

        return view('violations.index', ['violations' => $violations]);
    }

    public function media(string $filename)
    {
        $safeFilename = basename($filename);
        $candidates = [
            'detections/tanpa_apd/' . $safeFilename,
            'public/detections/tanpa_apd/' . $safeFilename,
            storage_path('app/public/detections/tanpa_apd/' . $safeFilename),
            public_path('storage/detections/tanpa_apd/' . $safeFilename),
        ];

        // Find first existing candidate
        $found = null;
        foreach ($candidates as $path) {
            if (is_string($path) && str_starts_with($path, storage_path()) && is_file($path)) {
                $found = $path;
                break;
            }

            if (is_string($path) && str_starts_with($path, public_path()) && is_file($path)) {
                $found = $path;
                break;
            }

            if (is_string($path) && Storage::exists($path)) {
                $found = $path;
                break;
            }
        }

        if (!$found) {
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360" role="img" aria-label="Violation image not found">
    <rect width="640" height="360" fill="#0f172a"/>
    <rect x="24" y="24" width="592" height="312" rx="20" fill="#111827" stroke="#334155" stroke-width="2" stroke-dasharray="10 8"/>
    <text x="320" y="160" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" fill="#e2e8f0">Gambar tidak ditemukan</text>
    <text x="320" y="198" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" fill="#94a3b8">File sudah tidak ada atau belum tersimpan</text>
</svg>
SVG;

            return response($svg, 200)->header('Content-Type', 'image/svg+xml');
        }

        // Resolve full filesystem path via Storage to avoid path mismatches
        if (str_starts_with($found, storage_path()) || str_starts_with($found, public_path())) {
            $fullPath = $found;
        } else {
            try {
                $fullPath = Storage::path($found);
            } catch (\Exception $e) {
                // Fallback to storage_path if Storage::path is not available
                $fullPath = storage_path('app/' . $found);
            }
        }

        if (!file_exists($fullPath)) {
            abort(404);
        }

        if (!is_readable($fullPath)) {
            // Return 403 if file exists but not readable by PHP process
            abort(403, 'File exists but is not readable by the application. Check filesystem permissions.');
        }

        $mime = null;
        try {
            $mime = Storage::mimeType($found);
        } catch (\Exception $e) {
            $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
        }

        return response()->file($fullPath, ['Content-Type' => $mime]);
    }

    public function destroy(string $filename)
    {
        $safeFilename = basename($filename);

        $candidates = [
            'detections/tanpa_apd/' . $safeFilename,
            'public/detections/tanpa_apd/' . $safeFilename,
            storage_path('app/public/detections/tanpa_apd/' . $safeFilename),
            public_path('storage/detections/tanpa_apd/' . $safeFilename),
        ];

        foreach ($candidates as $path) {
            if (is_string($path) && str_starts_with($path, storage_path()) && is_file($path)) {
                @unlink($path);
                continue;
            }

            if (is_string($path) && str_starts_with($path, public_path()) && is_file($path)) {
                @unlink($path);
                continue;
            }

            if (is_string($path) && Storage::exists($path)) {
                Storage::delete($path);
            }
        }

        if (Storage::exists('violations.json')) {
            $raw = json_decode(Storage::get('violations.json'), true) ?? [];
            $filtered = array_values(array_filter($raw, function ($item) use ($safeFilename) {
                return ($item['filename'] ?? '') !== $safeFilename;
            }));

            Storage::put('violations.json', json_encode($filtered, JSON_PRETTY_PRINT));
        }

        return redirect()->route('violations.index')->with('status', 'Data pelanggaran berhasil dihapus.');
    }
}
