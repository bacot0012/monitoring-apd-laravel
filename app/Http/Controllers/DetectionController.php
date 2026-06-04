<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Services\Esp32AlarmService;
use App\Models\DetectionResult;
use App\Models\AlarmSetting;

class DetectionController extends Controller
{
    private const VIOLATIONS_DIR = 'violations';
    private const VIOLATIONS_FILE = 'violations.json';
    private Esp32AlarmService $alarmService;

    public function __construct(Esp32AlarmService $alarmService)
    {
        $this->alarmService = $alarmService;
    }

    public function index()
    {
        $cameras = config('services.cameras', []);
        
        foreach ($cameras as $frameKey => &$camera) {
            // Priority: Database > Session > Config/Env
            $dbSetting = \App\Models\CameraSetting::where('frame_name', $frameKey)->first();
            
            if ($dbSetting && $dbSetting->ip) {
                // From database
                $camera['ip'] = $dbSetting->ip;
                $camera['port'] = $dbSetting->port;
            } elseif (session("camera.{$frameKey}.ip")) {
                // From session (fallback)
                $camera['ip'] = session("camera.{$frameKey}.ip");
                $camera['port'] = session("camera.{$frameKey}.port");
            }
            // Otherwise use config/env value
        }
        unset($camera);

        $dbSummary = [
            'today_tanpa_apd' => 0,
            'today_lengkap' => 0,
            'total_tanpa_apd' => 0,
            'total_lengkap' => 0,
        ];
        $alarmSetting = AlarmSetting::query()->first();

        try {
            $todayStart = now()->startOfDay();
            $todayEnd = now()->endOfDay();

            $dbSummary['today_tanpa_apd'] = DetectionResult::where('status', 'tanpa_apd')
                ->whereBetween('captured_at', [$todayStart, $todayEnd])
                ->count();
            $dbSummary['today_lengkap'] = DetectionResult::where('status', 'lengkap')
                ->whereBetween('captured_at', [$todayStart, $todayEnd])
                ->count();
            $dbSummary['total_tanpa_apd'] = DetectionResult::where('status', 'tanpa_apd')->count();
            $dbSummary['total_lengkap'] = DetectionResult::where('status', 'lengkap')->count();
        } catch (\Throwable $e) {
            \Log::warning('Failed to load detection summary from database: ' . $e->getMessage());
        }

        // Get recent detection results
        $recentDetections = DetectionResult::with('apdMonitoring.employee')
            ->latest('captured_at')
            ->take(10)
            ->get();

        // Get camera settings
        $cameraSettings = \App\Models\CameraSetting::all();

        return view('dashboard', [
            'cameras' => $cameras,
            'dbSummary' => $dbSummary,
            'alarmSetting' => $alarmSetting,
            'recentDetections' => $recentDetections,
            'cameraSettings' => $cameraSettings,
        ]);
    }

    public function detect(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image'],
        ]);

        $image = $request->file('image');
        $path = $image->store('temp');
        $fullPath = storage_path('app/' . $path);
        $output = $this->runDetectionScript($fullPath);
        
        $payload = json_decode($output, true);
        if (is_array($payload)) {
            $status = $this->resolveDetectionStatus($payload);
            $photoPath = $this->storeDetectionPhoto($fullPath, $status, 'upload', 'frame1');
            $this->recordDetectionResult($payload, 'upload', 'frame1', $photoPath);
        }

        if (is_array($payload) && data_get($payload, 'summary.alarm') === true) {
            $this->saveViolationPhoto($image, $fullPath, $payload);
            
            // Add frame context for alarm trigger
            $payload['frame_name'] = 'frame1';
            // Send alarm to ESP32-CAM berdasarkan mode trigger yang dikonfigurasi
            $this->triggerEsp32Alarm($payload);
        }
        
        Storage::delete($path);

        return $this->buildDetectionResponse($output);
    }

    public function saveVideo(Request $request)
    {
        $request->validate([
            'video' => ['required', 'file', 'mimes:mp4,avi,mov,webm', 'max:51200'], // Max 50MB
        ]);

        try {
            $video = $request->file('video');
            $timestamp = Carbon::now()->toIso8601String();
            $filename = 'video_' . Carbon::now()->format('YmdHis_') . uniqid() . '.' . $video->getClientOriginalExtension();
            
            // Store the video
            $storagePath = self::VIOLATIONS_DIR . '/' . $filename;
            $videoContent = file_get_contents($video->getRealPath());
            Storage::put($storagePath, $videoContent);

            // Update violations index with video
            $this->recordViolation([
                'timestamp' => $timestamp,
                'filename' => $filename,
                'type' => 'video',
                'detected_labels' => $request->input('labels', []),
                'frame_info' => $request->input('frame_info', []),
                'duration' => $request->input('duration', null),
            ]);

            // Copy to public storage for web access
            $publicPath = public_path('storage/' . self::VIOLATIONS_DIR . '/' . $filename);
            $publicDir = dirname($publicPath);
            if (!is_dir($publicDir)) {
                mkdir($publicDir, 0755, true);
            }
            copy(storage_path('app/' . $storagePath), $publicPath);

            return response()->json([
                'success' => true,
                'message' => 'Video berhasil disimpan',
                'filename' => $filename,
                'url' => route('violations.media', ['filename' => $filename])
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to save video: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan video: ' . $e->getMessage()
            ], 500);
        }
    }

    public function detectApi(Request $request)
    {
        $frame = $request->input('frame', $request->query('frame', 'frame1'));
        if (!in_array($frame, ['frame1', 'frame2', 'frame3', 'frame4', 'frame5'], true)) {
            return response()->json([
                'error' => 'Unsupported frame. Use frame1, frame2, frame3, frame4 or frame5.',
            ], 422);
        }

        $path = null;
        $originalImage = null;

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => ['required', 'image'],
            ]);

            $originalImage = $request->file('image');
            $path = $originalImage->store('temp');
        } else {
            $contentType = strtolower((string) $request->header('Content-Type', ''));
            $rawBody = $request->getContent();

            if (!str_contains($contentType, 'image/jpeg') && !str_contains($contentType, 'application/octet-stream')) {
                return response()->json([
                    'error' => 'Unsupported content type. Use image/jpeg or multipart/form-data.',
                ], 415);
            }

            if (!$rawBody) {
                return response()->json([
                    'error' => 'Image payload is required.',
                ], 422);
            }

            $path = 'temp/esp32_' . uniqid('', true) . '.jpg';
            Storage::put($path, $rawBody);
        }

        $fullPath = storage_path('app/' . $path);
        $output = $this->runDetectionScript($fullPath);
        
        $payload = json_decode($output, true);
        if (is_array($payload)) {
            $status = $this->resolveDetectionStatus($payload);
            $photoPath = $this->storeDetectionPhoto($fullPath, $status, 'api', $frame);
            $this->recordDetectionResult($payload, 'api', $frame, $photoPath);
        }

        if (is_array($payload) && data_get($payload, 'summary.alarm') === true) {
            $this->saveViolationPhotoFromPath($fullPath, $payload);
            
            // Add frame context for alarm trigger
            $payload['frame_name'] = $frame;
            // Send alarm to ESP32-CAM berdasarkan mode trigger yang dikonfigurasi
            $this->triggerEsp32Alarm($payload);
        }
        
        Storage::delete($path);

        $response = $this->buildDetectionResponse($output, false);
        $data = $response->getData(true);

        if ($response->status() >= 400 || !is_array($data)) {
            return $response;
        }

        $total = (int) data_get($data, 'summary.total', 0);
        $violation = (bool) data_get($data, 'summary.alarm', false);

        $data['cctv_mode'] = $total === 0;
        $data['violation'] = $violation;

        return response()->json($data);
    }

    private function saveViolationPhoto($uploadedFile, string $fullPath, array $payload)
    {
        try {
            $timestamp = Carbon::now()->toIso8601String();
            $filename = 'violation_' . Carbon::now()->format('YmdHis_') . uniqid() . '.jpg';
            
            // Store the image
            $storagePath = self::VIOLATIONS_DIR . '/' . $filename;
            $imageContent = file_get_contents($fullPath);
            Storage::put($storagePath, $imageContent);

            // Update violations index
            $this->recordViolation([
                'timestamp' => $timestamp,
                'filename' => $filename,
                'detected_labels' => array_column(
                    data_get($payload, 'detections', []),
                    'label'
                ),
                'frame_info' => data_get($payload, 'frame', []),
            ]);
        } catch (\Exception $e) {
            \Log::warning('Failed to save violation photo: ' . $e->getMessage());
        }
    }

    private function saveViolationPhotoFromPath(string $fullPath, array $payload)
    {
        try {
            $timestamp = Carbon::now()->toIso8601String();
            $filename = 'violation_' . Carbon::now()->format('YmdHis_') . uniqid() . '.jpg';
            
            // Store the image
            $storagePath = self::VIOLATIONS_DIR . '/' . $filename;
            $imageContent = file_get_contents($fullPath);
            Storage::put($storagePath, $imageContent);

            // Update violations index
            $this->recordViolation([
                'timestamp' => $timestamp,
                'filename' => $filename,
                'detected_labels' => array_column(
                    data_get($payload, 'detections', []),
                    'label'
                ),
                'frame_info' => data_get($payload, 'frame', []),
            ]);
        } catch (\Exception $e) {
            \Log::warning('Failed to save violation photo: ' . $e->getMessage());
        }
    }

    private function storeDetectionPhoto(string $fullPath, string $status, string $source, ?string $frameName = null): ?string
    {
        try {
            if (!is_file($fullPath)) {
                return null;
            }

            $frameSegment = $frameName ? $frameName . '_' : '';
            $filename = sprintf(
                '%s_%s%s_%s.jpg',
                $status,
                $frameSegment,
                Carbon::now()->format('YmdHis'),
                uniqid()
            );

            $relativePath = 'detections/' . $status . '/' . $filename;
            Storage::disk('public')->put($relativePath, file_get_contents($fullPath));

            return $relativePath;
        } catch (\Throwable $e) {
            \Log::warning('Failed to save detection photo: ' . $e->getMessage());
            return null;
        }
    }

    private function recordViolation(array $violationData)
    {
        $violations = [];
        
        if (Storage::exists(self::VIOLATIONS_FILE)) {
            $violations = json_decode(Storage::get(self::VIOLATIONS_FILE), true) ?? [];
        }

        $violations[] = $violationData;
        Storage::put(self::VIOLATIONS_FILE, json_encode($violations, JSON_PRETTY_PRINT));
    }

    private function triggerEsp32Alarm(array $payload)
    {
        try {
            $missingCount = (int) data_get($payload, 'summary.missing_count', 0);
            $missingLabels = data_get($payload, 'summary.missing_labels', []);
            $frame = data_get($payload, 'frame_name') ?? 'frame1';
            // Jika konfigurasi menunjukkan bahwa "semua APD tidak terpakai"
            // (yaitu semua label yang diharapkan muncul di daftar missing),
            // maka bunyikan alarm dan nyalakan LED merah.
            if ($this->shouldTriggerEsp32Alarm($missingCount, $missingLabels, $frame)) {
                $this->alarmService->sendAlarm([
                    'missing_count' => $missingCount,
                    'missing_labels' => $missingLabels,
                    'detected_count' => (int) data_get($payload, 'summary.total', 0),
                    'status' => 'all_missing',
                ]);
            } else {
                // Jika kondisi tidak terpenuhi, pastikan alarm dimatikan
                $this->alarmService->clearAlarm();
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to trigger ESP32 alarm: ' . $e->getMessage());
        }
    }

    private function shouldTriggerEsp32Alarm(int $missingCount, array $missingLabels = [], ?string $frame = null): bool
    {
        $setting = AlarmSetting::query()->first();
        $enabled = $setting ? (bool) $setting->enabled : true;

        if (!$enabled) {
            return false;
        }

        // Respect target frame if configured
        if ($setting && $setting->target_frame && $frame) {
            $targetFrame = strtolower((string) $setting->target_frame);
            if ($targetFrame !== 'both' && $frame !== $setting->target_frame) {
                return false;
            }
        }

        // Determine required labels for this frame (if configured)
        $required = $setting->missing_labels ?? [];
        if ($frame === 'frame1' && !empty($setting->missing_labels_frame1)) {
            $required = $setting->missing_labels_frame1;
        } elseif ($frame === 'frame2' && !empty($setting->missing_labels_frame2)) {
            $required = $setting->missing_labels_frame2;
        }

        // If no specific required labels configured, fallback to triggering
        // when at least one missing APD is detected (looser behaviour).
        if (empty($required)) {
            return $missingCount > 0;
        }

        // If required labels are configured, trigger only when ALL required
        // labels appear in the payload's missing labels (i.e. all APD not used).
        $missingLower = array_map('strtolower', $missingLabels ?: []);
        $requiredLower = array_map('strtolower', $required ?: []);

        foreach ($requiredLower as $r) {
            if (!in_array($r, $missingLower, true)) {
                return false;
            }
        }

        return true;
    }

    public function listViolations(Request $request)
    {
        try {
            $violations = [];
            
            if (Storage::exists(self::VIOLATIONS_FILE)) {
                $violations = json_decode(Storage::get(self::VIOLATIONS_FILE), true) ?? [];
            }

            // Filter by date range if provided
            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');
            
            if ($startDate || $endDate) {
                $start = $startDate ? new Carbon($startDate) : Carbon::minValue();
                $end = $endDate ? new Carbon($endDate) : Carbon::maxValue();
                $end->setTime(23, 59, 59);

                $violations = array_filter($violations, function ($v) use ($start, $end) {
                    try {
                        $date = new Carbon($v['timestamp'] ?? '');
                        return $date >= $start && $date <= $end;
                    } catch (\Exception) {
                        return false;
                    }
                });
            }

            // Add file URL for each violation
            $violations = array_map(function ($v) {
                $filename = $v['filename'] ?? '';
                return array_merge($v, [
                    'media_url' => $filename !== ''
                        ? asset('storage/detections/tanpa_apd/' . $filename)
                        : null,
                ]);
            }, $violations);

            // Return in reverse chronological order
            return response()->json([
                'violations' => array_reverse($violations),
                'total' => count($violations),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to list violations: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function runDetectionScript(string $fullPath): string
    {
        try {
            $serverUrl = rtrim(config('services.yolo_server.url', 'http://127.0.0.1:8001'), '/') . '/detect';
            
            // Attempt connection with retries
            $maxRetries = 2;
            $attempt = 0;
            
            while ($attempt < $maxRetries) {
                try {
                    $client = new \GuzzleHttp\Client([
                        'timeout' => 30,
                        'connect_timeout' => 5,
                        'http_errors' => false,
                    ]);

                    $response = $client->post($serverUrl, [
                        'body' => fopen($fullPath, 'r'),
                        'headers' => [
                            'Content-Type' => 'image/jpeg',
                            'Connection' => 'close',
                        ],
                    ]);
                    
                    if ($response->getStatusCode() === 200) {
                        return (string) $response->getBody();
                    } elseif ($response->getStatusCode() === 500) {
                        break;
                    }
                    
                    $attempt++;
                } catch (\GuzzleHttp\Exception\ConnectException $e) {
                    $attempt++;
                    if ($attempt >= $maxRetries) {
                        throw $e;
                    }
                    usleep(500000);
                } catch (\GuzzleHttp\Exception\RequestException $e) {
                    $attempt++;
                    if ($attempt >= $maxRetries) {
                        throw $e;
                    }
                    usleep(500000);
                }
            }
            
            throw new \Exception('YOLO server not responding after ' . $maxRetries . ' attempts');
            
        } catch (\Throwable $e) {
            \Log::warning('YOLO server unavailable, falling back to CLI inference: ' . $e->getMessage());

            $scriptPath = base_path('yolo-server/detect.py');
            $python = null;
            $pythonVersion = trim((string) shell_exec('python --version 2>&1'));
            if ($pythonVersion) {
                $python = 'python';
            } else {
                $pythonVersion = trim((string) shell_exec('python3 --version 2>&1'));
                if ($pythonVersion) {
                    $python = 'python3';
                } else {
                    $pythonVersion = trim((string) shell_exec('py --version 2>&1'));
                    if ($pythonVersion) {
                        $python = 'py';
                    }
                }
            }

            if (!$python) {
                \Log::error('CLI inference unavailable: no python executable found');
                return json_encode([ 'error' => 'CLI inference unavailable: python not found on server' ]);
            }

            $command = sprintf(
                '%s %s %s 2>&1',
                escapeshellarg($python),
                escapeshellarg($scriptPath),
                escapeshellarg($fullPath)
            );
            $output = (string) shell_exec($command);
            \Log::warning('CLI fallback detection output', [
                'command' => $command,
                'output' => trim($output),
            ]);

            // Ensure CLI fallback returns valid JSON; if not, provide a safe default
            $decoded = json_decode(trim($output), true);
            if (!is_array($decoded) || isset($decoded['error'])) {
                \Log::warning('CLI fallback produced invalid or errored JSON, returning safe default', [
                    'decoded' => $decoded,
                    'raw' => trim($output),
                ]);

                $safe = [
                    'frame' => ['width' => 0, 'height' => 0],
                    'model' => null,
                    'detections' => [],
                    'detected' => new \stdClass(),
                    'summary' => [
                        'total' => 0,
                        'missing_labels' => [],
                        'missing_count' => 0,
                        'missing_ppe' => false,
                        'alarm' => false,
                        'complete_count' => 0,
                    ],
                ];

                return json_encode($safe);
            }

            return $output;
        }
    }

    private function buildDetectionResponse(string $output, bool $includeRawOutput = true)
    {
        $payload = json_decode($output, true);

        if (!is_array($payload)) {
            \Log::error('Detection script returned invalid JSON output', ['output' => trim($output)]);

            $errorPayload = [
                'error' => 'Detection script returned an invalid response.',
            ];

            if ($includeRawOutput) {
                $errorPayload['raw_output'] = trim($output);
            }

            return response()->json($errorPayload, 500);
        }

        if (isset($payload['error'])) {
            return response()->json($payload, 500);
        }

        return response()->json($payload);
    }

    public function captureAndDetect(Request $request)
    {
        $frame = $request->query('frame', 'frame1');

        // --- Tambahan: Jika ada file upload (webcam USB), gunakan file upload ---
        if ($request->hasFile('image')) {
            $request->validate([
                'image' => ['required', 'image'],
            ]);
            $uploadedImage = $request->file('image');
            $path = $uploadedImage->store('temp');
            $fullPath = storage_path('app/' . $path);
            $output  = $this->runDetectionScript($fullPath);
            $payload = json_decode($output, true);
            if (is_array($payload)) {
                $status = $this->resolveDetectionStatus($payload);
                $photoPath = $this->storeDetectionPhoto($fullPath, $status, 'upload', $frame);
                $this->recordDetectionResult($payload, 'upload', $frame, $photoPath);
            }
            if (is_array($payload) && data_get($payload, 'summary.alarm') === true) {
                $this->saveViolationPhotoFromPath($fullPath, $payload);
                $payload['frame_name'] = $frame;
                $this->triggerEsp32Alarm($payload);
            }
            Storage::delete($path);
            $response = $payload;
            if (!is_array($response)) {
                return response()->json([
                    'error' => 'Detection script returned an invalid response.',
                    'raw_output' => trim($output),
                ], 500);
            }
            $response['detections_frame1'] = isset($payload['detections']) ? $payload['detections'] : [];
            $response['detections_frame2'] = [];
            return response()->json($response);
        }

        // --- Default: Ambil dari ESP32-CAM seperti biasa ---
        // Priority: Database > Session > Config/Env
        $dbSetting = \App\Models\CameraSetting::where('frame_name', $frame)->first();
        if ($dbSetting && $dbSetting->ip) {
            $ip   = $dbSetting->ip;
            $port = $dbSetting->port;
        } else {
            $ip   = session("camera.{$frame}.ip")   ?: config("services.cameras.{$frame}.ip")   ?: config('services.esp32_camera.ip');
            $port = session("camera.{$frame}.port") ?: config("services.cameras.{$frame}.port") ?: config('services.esp32_camera.port', 81);
        }

        if (!$ip) {
            return response()->json([
                'error' => 'Camera IP not configured. Set it via the dashboard or in .env.',
            ], 422);
        }

        $captureUrl = "http://{$ip}:{$port}/capture";

        try {
            $client = new \GuzzleHttp\Client([
                'timeout'         => 8,
                'connect_timeout' => 4,
            ]);

            $camResponse  = $client->get($captureUrl);
            $imageContent = $camResponse->getBody()->getContents();

            $path     = 'temp/capture_' . uniqid('', true) . '.jpg';
            Storage::put($path, $imageContent);
            $fullPath = storage_path('app/' . $path);

            $output  = $this->runDetectionScript($fullPath);
            $payload = json_decode($output, true);

            if (is_array($payload)) {
                $status = $this->resolveDetectionStatus($payload);
                $photoPath = $this->storeDetectionPhoto($fullPath, $status, 'capture', $frame);
                $this->recordDetectionResult($payload, 'capture', $frame, $photoPath);
            }

            if (is_array($payload) && data_get($payload, 'summary.alarm') === true) {
                $this->saveViolationPhotoFromPath($fullPath, $payload);
                // Add frame context for alarm trigger
                $payload['frame_name'] = $frame;
                $this->triggerEsp32Alarm($payload);
            }

            Storage::delete($path);

            // --- PATCH: Always return detections_frame1 and detections_frame2 for frontend compatibility ---
            $response = $payload;
            if (!is_array($response)) {
                return response()->json([
                    'error' => 'Detection script returned an invalid response.',
                    'raw_output' => trim($output),
                ], 500);
            }
            // Map single frame detection to detections_frame1, empty for frame2
            $response['detections_frame1'] = isset($payload['detections']) ? $payload['detections'] : [];
            $response['detections_frame2'] = [];
            // Optionally, if you want to support multi-frame in future, handle here
            return response()->json($response);

        } catch (\GuzzleHttp\Exception\ConnectException $e) {
            return response()->json([
                'error' => 'Tidak dapat terhubung ke kamera: ' . $e->getMessage(),
            ], 503);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            return response()->json([
                'error' => 'Gagal mengambil frame dari kamera: ' . $e->getMessage(),
            ], 503);
        } catch (\Exception $e) {
            \Log::error('captureAndDetect error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Capture failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function changeCameraIp(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'frame' => 'required|in:frame1,frame2,frame3,frame4,frame5',
            'ip' => 'required|ipv4',
            'port' => 'required|integer|min:1|max:65535',
        ]);

        $frame = $request->input('frame');
        $ip = $request->input('ip');
        $port = $request->input('port');

        try {
            // Store in database (persistent)
            \App\Models\CameraSetting::updateOrCreate(
                ['frame_name' => $frame],
                ['ip' => $ip, 'port' => $port, 'enabled' => true]
            );

            // Also store in session for immediate use
            session([
                "camera.{$frame}.ip" => $ip,
                "camera.{$frame}.port" => $port,
            ]);

            // Log the change
            \Log::info("Camera {$frame} IP changed to {$ip}:{$port}");

            return response()->json([
                'success' => true,
                'message' => "Kamera {$frame} berhasil diperbarui ke {$ip}:{$port}",
                'frame' => $frame,
                'ip' => $ip,
                'port' => $port,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to change camera IP: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Gagal mengubah IP kamera: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get latest detection photo for a frame
     * Usage: GET /api/latest-photo?frame=frame1
     * Returns: JPEG binary stream + JSON metadata
     */
    public function getLatestPhoto(Request $request)
    {
        $frame = $request->query('frame', 'frame1');
        
        // Ambil detection result terbaru untuk frame ini
        try {
            $latest = DetectionResult::where('frame_name', $frame)
                ->latest('captured_at')
                ->first();
        } catch (\Throwable $e) {
            \Log::warning('Failed to query latest detection result: ' . $e->getMessage());
            $latest = null;
        }
        
        $disk = Storage::disk('public');
        if ($latest && $latest->photo_path && $disk->exists($latest->photo_path)) {
            return response()->file($disk->path($latest->photo_path), [
                'Content-Type' => 'image/jpeg',
                'X-Frame-Name' => $frame,
                'X-Captured-At' => $latest->captured_at->toDateTimeString(),
                'X-Status' => $latest->status,
                'X-Detected-Total' => $latest->detected_total,
                'X-Missing-Count' => $latest->missing_count,
                'X-Latest-Photo-Source' => 'database',
                'Cache-Control' => 'no-cache, no-store',
            ]);
        }

        if ($latest && $latest->photo_path && !$disk->exists($latest->photo_path)) {
            \Log::warning('Latest photo record exists but file missing: ' . $latest->photo_path);
        }

        $fallbackPath = $this->findLatestStoredDetectionPhoto($frame);
        if ($fallbackPath && $disk->exists($fallbackPath)) {
            return response()->file($disk->path($fallbackPath), [
                'Content-Type' => 'image/jpeg',
                'X-Frame-Name' => $frame,
                'X-Captured-At' => date('Y-m-d H:i:s', filemtime($disk->path($fallbackPath))),
                'X-Status' => 'storage_fallback',
                'X-Detected-Total' => 0,
                'X-Missing-Count' => 0,
                'X-Latest-Photo-Source' => 'storage_fallback',
                'Cache-Control' => 'no-cache, no-store',
            ]);
        }

        return response()->json([
            'error' => 'No photo found for ' . $frame,
            'frame' => $frame,
        ], 404);
    }

    /**
     * Get latest photo metadata for a frame (JSON only)
     * Usage: GET /api/latest-photo-meta?frame=frame1
     */
    public function getLatestPhotoMeta(Request $request)
    {
        $frame = $request->query('frame', 'frame1');
        
        try {
            $latest = DetectionResult::where('frame_name', $frame)
                ->latest('captured_at')
                ->first();
        } catch (\Throwable $e) {
            \Log::warning('Failed to query latest photo metadata: ' . $e->getMessage());
            $latest = null;
        }
        
        if (!$latest) {
            $fallbackPath = $this->findLatestStoredDetectionPhoto($frame);
            if ($fallbackPath) {
                return response()->json([
                    'frame' => $frame,
                    'available' => true,
                    'captured_at' => date('Y-m-d H:i:s', filemtime(Storage::disk('public')->path($fallbackPath))),
                    'status' => 'storage_fallback',
                    'detected_total' => 0,
                    'missing_count' => 0,
                    'missing_items' => [],
                    'photo_url' => route('detection.latest-photo', ['frame' => $frame]) . '?t=' . time(),
                    'source' => 'storage_fallback',
                ]);
            }

            return response()->json([
                'frame' => $frame,
                'available' => false,
                'message' => 'No detection results yet',
            ]);
        }

        return response()->json([
            'frame' => $frame,
            'available' => true,
            'captured_at' => $latest->captured_at->toDateTimeString(),
            'status' => $latest->status,
            'detected_total' => $latest->detected_total,
            'missing_count' => $latest->missing_count,
            'missing_items' => $latest->missing_items,
            'photo_url' => route('detection.latest-photo', ['frame' => $frame]) . '?t=' . time(),
        ]);
    }

    private function findLatestStoredDetectionPhoto(?string $frame = null): ?string
    {
        try {
            $disk = Storage::disk('public');
            $files = $disk->allFiles('detections');
            if (empty($files)) {
                return null;
            }

            $filesWithTimes = [];
            foreach ($files as $file) {
                if (!$disk->exists($file)) {
                    continue;
                }
                if ($frame && str_contains($file, '_' . $frame . '_')) {
                    $filesWithTimes[$file] = $disk->lastModified($file);
                    continue;
                }
                if (!$frame) {
                    $filesWithTimes[$file] = $disk->lastModified($file);
                }
            }

            if (empty($filesWithTimes)) {
                return null;
            }

            arsort($filesWithTimes);
            return array_key_first($filesWithTimes);
        } catch (\Throwable $e) {
            \Log::warning('Failed to locate fallback detection photo: ' . $e->getMessage());
            return null;
        }
    }

    public function esp32Stream(Request $request)
    {
        $frame = $request->query('frame', 'frame1');

        $dbSetting = \App\Models\CameraSetting::where('frame_name', $frame)->first();
        if ($dbSetting && $dbSetting->ip) {
            $ip = $dbSetting->ip;
            $port = $dbSetting->port;
        } else {
            $ip = session("camera.{$frame}.ip") ?: config("services.cameras.{$frame}.ip") ?: config('services.esp32_camera.ip');
            $port = session("camera.{$frame}.port") ?: config("services.cameras.{$frame}.port") ?: config('services.esp32_camera.port', 81);
        }

        if (!$ip) {
            abort(422, 'ESP32 camera IP not configured.');
        }

        $streamUrl = "http://{$ip}:{$port}/stream";

        try {
            $client = new Client([
                'timeout' => 30,
                'connect_timeout' => 5,
            ]);

            $response = $client->get($streamUrl, [
                'stream' => true,
                'headers' => [
                    'Accept' => 'multipart/x-mixed-replace,*/*',
                ],
            ]);

            $contentType = $response->getHeaderLine('Content-Type') ?: 'multipart/x-mixed-replace; boundary=frame';

            return response()->stream(function () use ($response) {
                $body = $response->getBody();
                while (!$body->eof() && !connection_aborted()) {
                    echo $body->read(8192);
                    @ob_flush();
                    flush();
                }
            }, 200, [
                'Content-Type' => $contentType,
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Connection' => 'close',
            ]);
        } catch (\Exception $e) {
            \Log::warning('ESP32 stream proxy failed: ' . $e->getMessage(), ['url' => $streamUrl]);
            abort(502, 'Failed to proxy ESP32 stream.');
        }
    }

    /**
     * Health check: verifies YOLO script exists without requiring a camera.
     */
    public function health(Request $request)
    {
        $scriptPath = base_path('yolo-server/detect.py');
        $yoloAvailable = file_exists($scriptPath);

        $pythonVersion = null;
        if ($yoloAvailable && $request->boolean('with_python')) {
            $pythonVersion = trim(@shell_exec('python --version 2>&1') ?: @shell_exec('python3 --version 2>&1') ?: '');
            if (!$pythonVersion) {
                $pythonVersion = null;
            }
        }

        return response()->json([
            'status'         => 'ok',
            'yolo_available' => $yoloAvailable,
            'python_version' => $pythonVersion,
            'timestamp'      => now()->toIso8601String(),
        ]);
    }

    private function resolveDetectionStatus(array $payload): string
    {
        $missingCount = (int) data_get($payload, 'summary.missing_count', 0);

        return $missingCount > 0 ? 'tanpa_apd' : 'lengkap';
    }

    private function recordDetectionResult(array $payload, string $source, ?string $frameName = null, ?string $photoPath = null): void
    {
        try {
            $detectedTotal = (int) data_get($payload, 'summary.total', 0);
            $missingCount = (int) data_get($payload, 'summary.missing_count', 0);

            if ($detectedTotal <= 0) {
                return;
            }

            $status = $missingCount > 0 ? 'tanpa_apd' : 'lengkap';

            DetectionResult::create([
                'status' => $status,
                'detected_total' => $detectedTotal,
                'missing_count' => $missingCount,
                'alarm' => (bool) data_get($payload, 'summary.alarm', false),
                'source' => $source,
                'frame_name' => $frameName,
                'detected_labels' => array_values(array_unique(array_column(data_get($payload, 'detections', []), 'label'))),
                'missing_labels' => data_get($payload, 'summary.missing_labels', []),
                'detected_map' => data_get($payload, 'detected', []),
                'model' => data_get($payload, 'model'),
                'photo_path' => $photoPath,
                // Map to legacy schema fields where available
                'image_snapshot_path' => $photoPath ?? null,
                'detections' => data_get($payload, 'detections', []),
                'detection_time' => now(),
                'apd_monitoring_id' => null,
                'is_compliant' => $status === 'lengkap' ? 1 : 0,
                'captured_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Failed to save detection result to database: ' . $e->getMessage());
        }
    }

    public function testDetect(Request $request)
    {
        $frame = $request->query('frame', 'frame1');
        
        // Find random image from annotation dataset
        $annotationDir = base_path('yolo-server/dataset/images/train');
        
        if (!is_dir($annotationDir)) {
            return response()->json([
                'error' => 'Test images directory not found',
            ], 404);
        }
        
        $images = array_filter(
            scandir($annotationDir),
            fn($f) => in_array(pathinfo($f, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']) && is_file("$annotationDir/$f")
        );
        
        if (empty($images)) {
            return response()->json([
                'error' => 'No test images available in annotation folder',
            ], 404);
        }
        
        $randomImage = $annotationDir . '/' . array_rand(array_flip($images));
        
        try {
            $imageContent = file_get_contents($randomImage);
            if (!$imageContent) {
                return response()->json(['error' => 'Failed to read test image'], 500);
            }
            
            // Save temp file
            $path = 'temp/test_' . uniqid('', true) . '.jpg';
            Storage::put($path, $imageContent);
            $fullPath = storage_path('app/' . $path);
            
            // Run detection
            $output = $this->runDetectionScript($fullPath);
            $payload = json_decode($output, true);
            
            // Record result
            if (is_array($payload)) {
                $status = $this->resolveDetectionStatus($payload);
                $photoPath = $this->storeDetectionPhoto($fullPath, $status, 'test', $frame);
                $this->recordDetectionResult($payload, 'test', $frame, $photoPath);
            }
            
            // Trigger alarm if needed
            if (is_array($payload) && data_get($payload, 'summary.alarm') === true) {
                $payload['frame_name'] = $frame;
                $this->triggerEsp32Alarm($payload);
            }
            
            Storage::delete($path);
            
            // Return response with both frame detections
            $response = $payload ?? [];
            $response['detections_frame1'] = isset($payload['detections']) ? $payload['detections'] : [];
            $response['detections_frame2'] = [];
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            \Log::error('testDetect error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Test detection failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}