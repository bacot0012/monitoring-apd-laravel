<?php

namespace App\Services;

use App\Models\AlarmSetting;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class Esp32AlarmService
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 5,
            'connect_timeout' => 3,
        ]);
    }

    /**
     * Send alarm signal to ESP32-CAM
     * 
     * @param array $data Alarm data containing detection information
     * @return bool True if alarm was sent successfully
     */
    public function sendAlarm(array $data = []): bool
    {
        [$esp32Ip, $esp32Port, $enabled] = $this->getEsp32Endpoint();

        if (!$enabled) {
            return false;
        }
        
        if (!$esp32Ip) {
            Log::warning('ESP32-CAM IP address not configured. Set ESP32_CAMERA_IP in .env');
            return false;
        }

        $url = "http://{$esp32Ip}:{$esp32Port}/alarm";
        
        try {
            $response = $this->client->post($url, [
                'json' => [
                    'alarm' => true,
                    'led' => true,  // Nyalakan LED
                    'timestamp' => now()->toIso8601String(),
                    'missing_count' => $data['missing_count'] ?? 0,
                    'missing_labels' => $data['missing_labels'] ?? [],
                    'detected_count' => $data['detected_count'] ?? 0,
                    'status' => 'complete',  // APD lengkap
                ],
            ]);

            $statusCode = $response->getStatusCode();
            
            if ($statusCode >= 200 && $statusCode < 300) {
                Log::info("Alarm sent to ESP32-CAM (APD lengkap)", [
                    'ip' => $esp32Ip,
                    'status' => $statusCode,
                ]);
                return true;
            }
            
            Log::warning("ESP32-CAM returned status {$statusCode}");
            return false;
            
        } catch (GuzzleException $e) {
            Log::warning("Failed to send alarm to ESP32-CAM", [
                'ip' => $esp32Ip,
                'error' => $e->getMessage(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error("Unexpected error sending alarm to ESP32-CAM", [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Turn off alarm on ESP32-CAM
     * 
     * @return bool True if alarm was turned off successfully
     */
    public function clearAlarm(): bool
    {
        [$esp32Ip, $esp32Port, $enabled] = $this->getEsp32Endpoint();

        if (!$enabled) {
            return false;
        }
        
        if (!$esp32Ip) {
            return false;
        }

        $url = "http://{$esp32Ip}:{$esp32Port}/alarm/clear";
        
        try {
            $response = $this->client->post($url, [
                'json' => [
                    'alarm' => false,
                    'led' => false,  // Matikan LED
                    'timestamp' => now()->toIso8601String(),
                    'status' => 'incomplete',  // APD tidak lengkap
                ],
            ]);

            $statusCode = $response->getStatusCode();
            
            if ($statusCode >= 200 && $statusCode < 300) {
                Log::info("Alarm cleared on ESP32-CAM (APD tidak lengkap)", [
                    'ip' => $esp32Ip,
                    'status' => $statusCode,
                ]);
                return true;
            }
            
            Log::warning("ESP32-CAM returned status {$statusCode} for clear alarm");
            return false;
            
        } catch (GuzzleException $e) {
            Log::warning("Failed to clear alarm on ESP32-CAM", [
                'ip' => $esp32Ip,
                'error' => $e->getMessage(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error("Unexpected error clearing alarm on ESP32-CAM", [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    private function getEsp32Endpoint(): array
    {
        try {
            $setting = AlarmSetting::query()->first();

            if ($setting) {
                return [
                    $setting->esp32_ip ?: config('services.esp32_camera.ip'),
                    (int) ($setting->esp32_port ?: config('services.esp32_camera.port', 80)),
                    (bool) $setting->enabled,
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to load alarm settings from database', [
                'error' => $e->getMessage(),
            ]);
        }

        return [
            config('services.esp32_camera.ip'),
            (int) config('services.esp32_camera.port', 80),
            true,
        ];
    }
}
