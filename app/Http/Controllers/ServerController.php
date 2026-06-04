<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class ServerController extends Controller
{
    /**
     * Check if Python API server is running
     */
    public function status(Request $request)
    {
        try {
            // Ambil URL YOLO server dari config
            $timeout = 2;
            $yoloUrl = rtrim(config('services.yolo_server.url', 'http://127.0.0.1:8001'), '/') . '/health';
            $ch = curl_init($yoloUrl);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($httpCode === 200 || $result !== false) {
                return response()->json([
                    'status' => 'healthy',
                    'message' => 'Python API server is running',
                    'server_url' => $yoloUrl
                ]);
            }
            return response()->json([
                'status' => 'offline',
                'message' => 'Python API server is not running'
            ], 503);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Start Python API server
     */
    public function start(Request $request)
    {
        try {
            // Check if already running
            $ch = curl_init('http://127.0.0.1:8001/health');
            curl_setopt($ch, CURLOPT_TIMEOUT, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 || $result !== false) {
                return response()->json([
                    'status' => 'already_running',
                    'message' => 'Python API server is already running',
                    'server_url' => 'http://127.0.0.1:5000'
                ]);
            }
            
            // Start the server
            $pythonPath = base_path('yolo-server');
            $scriptPath = $pythonPath . '/server.py';
            
            // Check if script exists
            if (!file_exists($scriptPath)) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'YOLO server script not found at: ' . $scriptPath
                ], 404);
            }
            
            // Start process
            $process = new Process(['python', $scriptPath]);
            $process->setWorkingDirectory($pythonPath);
            $process->setTimeout(null);
            $process->start();
            
            // Give server time to start
            sleep(2);
            
            // Verify server started
            $ch = curl_init('http://127.0.0.1:8001/health');
            curl_setopt($ch, CURLOPT_TIMEOUT, 2);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($httpCode === 200 || $result !== false) {
                return response()->json([
                    'status' => 'started',
                    'message' => 'YOLO server started successfully',
                    'server_url' => 'http://127.0.0.1:8001'
                ]);
            }
            return response()->json([
                'status' => 'started_but_not_responding',
                'message' => 'YOLO server process started but not responding yet. Try again in a moment.',
                'server_url' => 'http://127.0.0.1:8001'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Failed to start server: ' . $e->getMessage()
            ], 500);
        }
    }
}
