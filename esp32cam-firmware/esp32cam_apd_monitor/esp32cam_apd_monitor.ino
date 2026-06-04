
/**
 * =============================================================
 *  APD Monitoring – ESP32-CAM Firmware (SIMPLIFIED)
 *  Board  : AI Thinker ESP32-CAM
 *  Port   : 81
 *
 *  WORKFLOW:
 *    1. Capture foto setiap 3 detik
 *    2. Upload ke Laravel HTTPS (multipart/form-data)
 *    3. Laravel: Run YOLO detection → return missing_count
 *    4. ESP32: Parse response → kontrol buzzer + LED
 *
 *  Endpoint yang disediakan (SIMPLIFIED):
 *    GET  /capture       → snapshot JPEG untuk test
 *    POST /alarm         → Laravel trigger alarm (optional)
 *    POST /alarm/clear   → Laravel clear alarm (optional)
 *
 *  ALARM LOGIC (INVERTED):
 *    • missing_count = 0   → APD LENGKAP      → buzzer SILENT, LED hijau
 *    • missing_count > 0   → APD TIDAK LENGKAP → buzzer BUNYI, LED merah berkedip
 *
 *  Wiring:
 *    ┌──────────────┬──────────────────────────────────────────┐
 *    │ Komponen     │ Pin ESP32-CAM                            │
 *    ├──────────────┼──────────────────────────────────────────┤
 *    │ Buzzer (+)   │ GPIO 14  (melalui resistor 100Ω)         │
 *    │ Buzzer (-)   │ GND                                      │
 *    ├──────────────┼──────────────────────────────────────────┤
 *    │ LED Merah    │ GPIO 13  (melalui resistor 220Ω)         │
 *    │ LED Hijau    │ GPIO 15  (melalui resistor 220Ω)         │
 *    │ LED Biru     │ GPIO  2  (melalui resistor 220Ω)         │
 *    │ LED GND (kaki ke-4, common cathode) │ GND              │
 *    └──────────────┴──────────────────────────────────────────┘
 *
 *  Library yang diperlukan (Arduino Library Manager):
 *    - ArduinoJson  (Benoit Blanchon)
 *    - esp32 board package (Espressif)
 *
 *  Board setting di Arduino IDE:
 *    Board       : AI Thinker ESP32-CAM
 *    Partition   : Huge APP (3MB No OTA / 1MB SPIFFS)
 *    Flash Freq  : 80MHz
 *    Upload Speed: 115200  (GPIO 0 ke GND saat upload)
 * =============================================================
 */

#include "esp_camera.h"
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include <WebServer.h>
#include <ArduinoJson.h>
#include <driver/ledc.h>
#include <esp32-hal-ledc.h>

// ============================================================
//  KONFIGURASI – sesuaikan sebelum upload
// ============================================================
const char* WIFI_SSID      = "TP-LINK_B28BC0";
const char* WIFI_PASS      = "13155896";

// IP server Laravel di hosting
const char* LARAVEL_HOST   = "airnavmonitoring.my.id";
const uint16_t LARAVEL_PORT = 443;  // HTTPS port

// Upload ke Laravel API endpoint HTTPS (untuk hosting)
const char* uploadUrl = "https://airnavmonitoring.my.id/api/upload-camera";
const char* FRAME_NAME = "frame1"; // Set ke "frame2" untuk board/bagian kedua
unsigned long lastUpload = 0;
const unsigned long UPLOAD_INTERVAL_MS = 3000; // 3 detik interval untuk mengurangi beban server

// DHCP otomatis: biarkan router memberikan IP ke ESP32

// ============================================================
//  PIN DEFINITIONS
// ============================================================
#define PIN_BUZZER    14   // PWM-capable, aktif HIGH
#define PIN_LED_RED   13
#define PIN_LED_GREEN 15
#define PIN_LED_BLUE   2   // GPIO 2 aman dari masalah boot strapping

// LEDC PWM untuk buzzer (passive buzzer → bunyi nada; active buzzer OK juga)
// Catatan: ESP32 Arduino core v3.x tidak pakai channel, langsung pakai pin
// PENTING: Kamera AI Thinker pakai LEDC_CHANNEL_0 + LEDC_TIMER_0
//          Buzzer HARUS pakai timer berbeda (LEDC_TIMER_1) agar tidak konflik
#define BUZZER_FREQ_HZ    2000
#define BUZZER_RESOLUTION    8  // 8-bit → nilai duty 0-255
// Use a separate LEDC channel for the buzzer to avoid clashing with camera
#define BUZZER_CHANNEL 1

// ============================================================
//  KONFIGURASI KAMERA – AI Thinker ESP32-CAM
// ============================================================
#define PWDN_GPIO_NUM     32
#define RESET_GPIO_NUM    -1
#define XCLK_GPIO_NUM      0
#define SIOD_GPIO_NUM     26
#define SIOC_GPIO_NUM     27
#define Y9_GPIO_NUM       35
#define Y8_GPIO_NUM       34
#define Y7_GPIO_NUM       39
#define Y6_GPIO_NUM       36
#define Y5_GPIO_NUM       21
#define Y4_GPIO_NUM       19
#define Y3_GPIO_NUM       18
#define Y2_GPIO_NUM        5
#define VSYNC_GPIO_NUM    25
#define HREF_GPIO_NUM     23
#define PCLK_GPIO_NUM     22

// ============================================================
//  STATE GLOBAL
// ============================================================
WebServer server(81);

bool  alarmActive    = false;
bool  buzzerMuted    = false;
unsigned long alarmStartMs   = 0;
unsigned long lastBlinkMs    = 0;
bool  blinkState     = false;

// Alarm otomatis mati setelah 15 detik
const unsigned long ALARM_TIMEOUT_MS = 15000UL;

// ============================================================
//  LED HELPERS
// ============================================================
void setLED(bool r, bool g, bool b) {
    digitalWrite(PIN_LED_RED,   r ? HIGH : LOW);
    digitalWrite(PIN_LED_GREEN, g ? HIGH : LOW);
    digitalWrite(PIN_LED_BLUE,  b ? HIGH : LOW);
}

inline void ledOff()    { setLED(false, false, false); }
inline void ledRed()    { setLED(true,  false, false); }
inline void ledGreen()  { setLED(false, true,  false); }
inline void ledBlue()   { setLED(false, false, true);  }
inline void ledYellow() { setLED(true,  true,  false); }
inline void ledWhite()  { setLED(true,  true,  true);  }

// ============================================================
//  BUZZER HELPERS
// ============================================================
void buzzerOn() {
    if (buzzerMuted) return;
    ledcWrite(PIN_BUZZER, 128);   // 50 % duty cycle
}

void buzzerOff() {
    ledcWrite(PIN_BUZZER, 0);
}

// Forward declarations: ensure functions are visible to callers above
void activateAlarmIncomplete(int missingCount = 1);
void deactivateAlarm();


/**
 * Upload image ke Laravel HTTPS dengan multipart form-data
 * Format: POST /api/upload-camera
 * Body: multipart/form-data dengan field "image" (JPEG binary)
 * Response: JSON dengan status APD
 * 
 * HTTPS → SSL/TLS required → setInsecure() untuk self-signed cert atau skip validation
 */
void uploadImageToLaravel(const char* frameName = "frame1") {
    camera_fb_t *fb = esp_camera_fb_get();
    if (!fb) {
        Serial.println("[UPLOAD] Gagal ambil foto dari kamera");
        return;
    }

    WiFiClientSecure client;
    client.setInsecure();  // Bypass SSL validation

    Serial.printf("[UPLOAD] Mengirim %s ke HTTPS %s:%d/api/upload-camera\n", frameName, LARAVEL_HOST, LARAVEL_PORT);

    if (WiFi.status() != WL_CONNECTED) {
        Serial.println("[UPLOAD] WiFi tidak terhubung, upload dibatalkan");
        esp_camera_fb_return(fb);
        return;
    }

    IPAddress laravelIP;
    bool dnsOk = WiFi.hostByName(LARAVEL_HOST, laravelIP);
    if (dnsOk) {
        Serial.printf("[UPLOAD] DNS OK: %s -> %s\n", LARAVEL_HOST, laravelIP.toString().c_str());
    } else {
        Serial.printf("[UPLOAD] DNS gagal untuk %s\n", LARAVEL_HOST);
    }

    bool connected = client.connect(LARAVEL_HOST, LARAVEL_PORT);
    if (!connected && dnsOk) {
        Serial.printf("[UPLOAD] Connect by hostname gagal, coba langsung ke IP %s\n", laravelIP.toString().c_str());
        connected = client.connect(laravelIP, LARAVEL_PORT);
    }

    if (!connected) {
        Serial.printf("[UPLOAD] Gagal koneksi ke %s:%d\n", LARAVEL_HOST, LARAVEL_PORT);
        esp_camera_fb_return(fb);
        return;
    }

    // Siapkan multipart boundary
    const char* boundary = "----ESP32CAMFrame";
    String contentType = String("multipart/form-data; boundary=") + boundary;
    
    // Build multipart body with frame field and image field
    String body = String("--") + boundary + "\r\n";
    body += "Content-Disposition: form-data; name=\"frame\"\r\n\r\n";
    body += frameName;
    body += "\r\n";
    body += String("--") + boundary + "\r\n";
    body += "Content-Disposition: form-data; name=\"image\"; filename=\"frame.jpg\"\r\n";
    body += "Content-Type: image/jpeg\r\n\r\n";
    
    String ending = String("\r\n--") + boundary + "--\r\n";
    
    uint32_t totalLen = body.length() + fb->len + ending.length();
    
    // Kirim HTTPS request
    String requestPath = String("/api/upload-camera?frame=") + frameName;
    client.printf("POST %s HTTP/1.1\r\n", requestPath.c_str());
    client.printf("Host: %s\r\n", LARAVEL_HOST);
    client.printf("Content-Type: %s\r\n", contentType.c_str());
    client.printf("Content-Length: %d\r\n", totalLen);
    client.print("User-Agent: ESP32-CAM\r\n");
    client.print("Connection: close\r\n");
    client.print("\r\n");
    
    // Kirim body multipart
    client.print(body);
    client.write(fb->buf, fb->len);
    client.print(ending);
    
    // Baca response status
    unsigned long timeout = millis();
    int httpCode = 0;
    bool headerParsed = false;
    String responseBody = "";
    int missingCount = 0;
    
    while (client.connected() && millis() - timeout < 10000) {
        if (client.available()) {
            String line = client.readStringUntil('\n');
            
            if (!headerParsed && line.startsWith("HTTP/")) {
                int spacePos = line.indexOf(' ');
                int spacePos2 = line.indexOf(' ', spacePos + 1);
                if (spacePos > 0 && spacePos2 > spacePos) {
                    String codeStr = line.substring(spacePos + 1, spacePos2);
                    httpCode = codeStr.toInt();
                    headerParsed = true;
                    Serial.printf("[UPLOAD] HTTP Response: %d\n", httpCode);
                }
            } else if (headerParsed && line.length() > 0 && line != "\r") {
                // Parse response body untuk ambil missing_count
                if (line.indexOf("missing_count") >= 0) {
                    // Format: "...\"missing_count\":2,..."
                    int pos = line.indexOf("missing_count") + 15;  // ":" + 1
                    missingCount = line.charAt(pos) - '0';
                }
                responseBody += line + "\n";
            }
            timeout = millis();
        }
        delay(5);
    }
    
    client.stop();
    esp_camera_fb_return(fb);
    
    if (httpCode == 200) {
        Serial.printf("[UPLOAD] ✓ %s uploaded OK (HTTP 200)\n", frameName);
        
        // UPDATE BUZZER & LED berdasarkan missing_count
        if (missingCount > 0) {
            // APD TIDAK LENGKAP → buzzer aktif (peringatan)
            activateAlarmIncomplete(missingCount);
            Serial.printf("[ALARM] APD TIDAK LENGKAP! Buzzer ON (missing: %d)\n", missingCount);
        } else {
            // APD LENGKAP → buzzer silent
            deactivateAlarm();
            Serial.println("[ALARM] APD LENGKAP! Buzzer OFF");
        }
    } else if (httpCode > 0) {
        Serial.printf("[UPLOAD] ✗ %s error (HTTP %d)\n", frameName, httpCode);
    } else {
        Serial.println("[UPLOAD] ✗ No response or timeout");
    }
}

// Wrapper untuk backward compatibility
void uploadImage() {
    uploadImageToLaravel(FRAME_NAME);
}

// Beep pendek non-blocking (hanya dipakai saat startup/test)
void beep(uint16_t ms = 200) {
    buzzerOn();
    delay(ms);
    buzzerOff();
}

// ============================================================
//  ALARM CONTROL (REVISED)
//  APD TIDAK LENGKAP → buzzer ON (peringatan)
//  APD LENGKAP → buzzer OFF (senyap)
// ============================================================
void activateAlarmIncomplete(int missingCount) {
    // APD tidak lengkap → buzzer bunyi sebagai peringatan
    alarmActive = true;
    alarmStartMs = millis();
    lastBlinkMs = 0;
    blinkState = false;
    buzzerOn();      // Buzzer ON (peringatan)
    ledRed();        // LED merah
}

void deactivateAlarm() {
    // APD lengkap → semua senyap
    alarmActive = false;
    buzzerOff();
    ledGreen();      // LED hijau (normal)
    delay(100);
    ledOff();        // Matikan LED
}

// ============================================================
//  INISIALISASI KAMERA
// ============================================================
bool initCamera() {
    camera_config_t cfg;
    // Kamera AI Thinker wajib pakai LEDC_CHANNEL_0 + LEDC_TIMER_0
    // Buzzer harus memakai pin/channel berbeda (sudah di-attach setelah init kamera)
    cfg.ledc_channel = LEDC_CHANNEL_0;
    cfg.ledc_timer   = LEDC_TIMER_0;
    cfg.pin_d0       = Y2_GPIO_NUM;
    cfg.pin_d1       = Y3_GPIO_NUM;
    cfg.pin_d2       = Y4_GPIO_NUM;
    cfg.pin_d3       = Y5_GPIO_NUM;
    cfg.pin_d4       = Y6_GPIO_NUM;
    cfg.pin_d5       = Y7_GPIO_NUM;
    cfg.pin_d6       = Y8_GPIO_NUM;
    cfg.pin_d7       = Y9_GPIO_NUM;
    cfg.pin_xclk     = XCLK_GPIO_NUM;
    cfg.pin_pclk     = PCLK_GPIO_NUM;
    cfg.pin_vsync    = VSYNC_GPIO_NUM;
    cfg.pin_href     = HREF_GPIO_NUM;
    cfg.pin_sscb_sda = SIOD_GPIO_NUM;
    cfg.pin_sscb_scl = SIOC_GPIO_NUM;
    cfg.pin_pwdn     = PWDN_GPIO_NUM;
    cfg.pin_reset    = RESET_GPIO_NUM;
    cfg.xclk_freq_hz = 20000000;
    cfg.pixel_format = PIXFORMAT_JPEG;
    cfg.frame_size   = FRAMESIZE_VGA;   // 640×480
    cfg.jpeg_quality = 12;              // 0–63, makin kecil makin tajam
    cfg.fb_count     = 2;

    esp_err_t err = esp_camera_init(&cfg);
    if (err != ESP_OK) {
        Serial.printf("[CAM] GAGAL inisialisasi: 0x%x\n", err);
        return false;
    }
    Serial.println("[CAM] Kamera siap");
    return true;
}

// ============================================================
//  CORS HELPER
// ============================================================
void addCORSHeaders() {
    server.sendHeader("Access-Control-Allow-Origin",  "*");
    server.sendHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS");
    server.sendHeader("Access-Control-Allow-Headers", "Content-Type, X-CSRF-TOKEN");
}

// ============================================================
//  ROUTE: GET /stream  (MJPEG – non-blocking via chunked transfer)
// ============================================================

// Simpan pointer client streaming aktif agar loop() bisa melanjutkannya
WiFiClient streamClient;
bool streamActive = false;
unsigned long lastFrameMs = 0;
const uint16_t FRAME_INTERVAL_MS = 1000;  // 1 fps, kirim foto sekali setiap 1 detik

// ============================================================
//  ROUTE: GET /capture  (snapshot satu frame)
// ============================================================
void handleCapture() {
    addCORSHeaders();

    camera_fb_t* fb = esp_camera_fb_get();
    if (!fb) {
        server.send(503, "application/json", "{\"error\":\"Gagal ambil gambar\"}");
        return;
    }

    // Kirim response JPEG secara langsung ke client (binary)
    WiFiClient client = server.client();
    client.setNoDelay(true);
    client.print("HTTP/1.1 200 OK\r\n");
    client.print("Content-Type: image/jpeg\r\n");
    client.print("Content-Length: " + String(fb->len) + "\r\n");
    client.print("Connection: close\r\n\r\n");
    client.write(fb->buf, fb->len);
    esp_camera_fb_return(fb);
    client.stop();
}

// ============================================================
//  ROUTE: POST /alarm  (untuk testing/debugging)
// ============================================================
void handleAlarmPost() {
    addCORSHeaders();

    StaticJsonDocument<256> doc;
    DeserializationError err = deserializeJson(doc, server.arg("plain"));

    // Jika alarm:false dikirim, matikan alarm
    if (!err && doc.containsKey("alarm") && doc["alarm"] == false) {
        deactivateAlarm();
        server.send(200, "application/json", "{\"status\":\"cleared\"}");
        return;
    }

    // APD tidak lengkap: buzzer peringatan
    int missingCount = 0;
    if (!err && doc.containsKey("missing_count")) {
        missingCount = (int)doc["missing_count"];
    }

    activateAlarmIncomplete(missingCount);

    String json = "{\"status\":\"alarm\",\"missing_count\":";
    json += missingCount;
    json += "}";
    server.send(200, "application/json", json);
}

// ============================================================
//  ROUTE: POST /alarm/clear
// ============================================================
void handleAlarmClear() {
    addCORSHeaders();
    deactivateAlarm();
    server.send(200, "application/json", "{\"status\":\"cleared\"}");
}

// ============================================================
//  ROUTE: GET /buzzer/status
// ============================================================
void handleBuzzerStatus() {
    addCORSHeaders();
    String json = "{\"muted\":";
    json += buzzerMuted ? "true" : "false";
    json += ",\"alarm_active\":";
    json += alarmActive ? "true" : "false";
    json += "}";
    server.send(200, "application/json", json);
}

// ============================================================
//  ROUTE: POST /buzzer/mute
//  Body JSON: {"muted":true}
// ============================================================
void handleBuzzerMute() {
    addCORSHeaders();

    StaticJsonDocument<128> doc;
    DeserializationError err = deserializeJson(doc, server.arg("plain"));

    if (err || !doc.containsKey("muted")) {
        server.send(400, "application/json", "{\"error\":\"Parameter 'muted' diperlukan\"}");
        return;
    }

    buzzerMuted = (bool)doc["muted"];
    if (buzzerMuted) {
        buzzerOff();
    } else if (alarmActive) {
        buzzerOn();
    }

    String json = "{\"muted\":";
    json += buzzerMuted ? "true" : "false";
    json += "}";
    server.send(200, "application/json", json);
}

// ============================================================
//  UPLOAD SNAPSHOT TO LARAVEL
// ============================================================
// Trigger with GET /send
void sendSnapshotToServer(const char* path) {
    camera_fb_t* fb = esp_camera_fb_get();
    if (!fb) {
        Serial.println("[UPLOAD] Gagal ambil gambar");
        return;
    }

    WiFiClient client;
    Serial.printf("[UPLOAD] Menghubungi %s:%u%s\n", LARAVEL_HOST, LARAVEL_PORT, path);
    if (!client.connect(LARAVEL_HOST, LARAVEL_PORT)) {
        Serial.println("[UPLOAD] Gagal koneksi ke server");
        esp_camera_fb_return(fb);
        return;
    }

    const char* boundary = "----ESP32CAM";
    String begin = String("--") + boundary + "\r\n";
    begin += "Content-Disposition: form-data; name=\"image\"; filename=\"capture.jpg\"\r\n";
    begin += "Content-Type: image/jpeg\r\n\r\n";

    String ending = String("\r\n--") + boundary + "--\r\n";

    // Use HTTP/1.0 so we can close connection instead of calculating Content-Length
    client.print(String("POST ") + path + " HTTP/1.0\r\n");
    client.print(String("Host: ") + LARAVEL_HOST + "\r\n");
    client.print(String("Content-Type: multipart/form-data; boundary=") + boundary + "\r\n");
    client.print("Connection: close\r\n\r\n");

    // Send body
    client.print(begin);
    client.write(fb->buf, fb->len);
    client.print(ending);

    // Read server response (optional)
    unsigned long timeout = millis();
    while (client.connected() && millis() - timeout < 3000) {
        while (client.available()) {
            String line = client.readStringUntil('\n');
            Serial.println(line);
            timeout = millis();
        }
        delay(10);
    }

    client.stop();
    esp_camera_fb_return(fb);
    Serial.println("[UPLOAD] Selesai");
}

// ============================================================
//  ROUTE: OPTIONS  (CORS preflight)
// ============================================================
void handleOptions() {
    addCORSHeaders();
    server.send(204);
}

void handleNotFound() {
    server.send(404, "text/plain", "Not Found");
}

// ============================================================
//  SETUP
// ============================================================
void setup() {
    Serial.begin(115200);
    Serial.println("\n========================================");
    Serial.println("  APD Monitoring — ESP32-CAM Firmware");
    Serial.println("========================================");

    // --- GPIO OUTPUT ---
    pinMode(PIN_LED_RED,   OUTPUT);
    pinMode(PIN_LED_GREEN, OUTPUT);
    pinMode(PIN_LED_BLUE,  OUTPUT);
    ledOff();

    // Indikasi boot: biru menyala
    ledBlue();

    // --- KAMERA (init dulu sebelum buzzer, agar LEDC_CHANNEL_0 milik kamera) ---
    if (!initCamera()) {
        // Blinking merah = kamera gagal
        for (int i = 0; i < 20; i++) {
            ledRed(); delay(100);
            ledOff(); delay(100);
        }
    }

    // --- BUZZER PWM (setelah kamera agar tidak rebut LEDC_CHANNEL_0) ---
    // Configure the buzzer with the ESP32 core 3.x LEDC API
    ledcAttach(PIN_BUZZER, BUZZER_FREQ_HZ, BUZZER_RESOLUTION);
    buzzerOff();

    // --- WIFI ---
    Serial.printf("[WiFi] Menghubungkan ke '%s' dengan DHCP otomatis\n", WIFI_SSID);
    
    // DHCP otomatis: biarkan DHCP server router memberikan IP
    WiFi.begin(WIFI_SSID, WIFI_PASS);
    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts < 20) {
        delay(500);
        Serial.print(".");
        attempts++;
    }
    Serial.println();
    if (WiFi.status() == WL_CONNECTED) {
        Serial.print("[WiFi] Terhubung! IP: ");
        Serial.println(WiFi.localIP());
    } else {
        Serial.println("[WiFi] Koneksi gagal setelah 20 attempt");
    }

    // --- WEB SERVER ROUTES (SIMPLIFIED) ---
    server.on("/capture",          HTTP_GET,     handleCapture);          // Test snapshot
    server.on("/alarm",            HTTP_POST,    handleAlarmPost);         // Laravel trigger
    server.on("/alarm/clear",      HTTP_POST,    handleAlarmClear);        // Laravel clear
    server.onNotFound(handleNotFound);
    server.begin();

    Serial.println("[SERVER] Berjalan di port 81 (SIMPLIFIED MODE)");
    String ip = WiFi.localIP().toString();
    Serial.printf("  /capture          → http://%s:81/capture\n", ip.c_str());
    Serial.printf("  /alarm            → http://%s:81/alarm (POST)\n",   ip.c_str());
    Serial.printf("  /alarm/clear      → http://%s:81/alarm/clear (POST)\n", ip.c_str());
    Serial.println("========================================");

    // Indikasi siap: 2× beep + kedip hijau
    beep(100); delay(100); beep(100);
    for (int i = 0; i < 2; i++) {
        ledGreen(); delay(300);
        ledOff();   delay(200);
    }
    Serial.println("[BOOT] Sistem siap!");
}

// ============================================================
//  LOOP (SIMPLIFIED)
// ============================================================
void loop() {
    server.handleClient();

    // Upload foto setiap 3 detik
    if (WiFi.status() == WL_CONNECTED && millis() - lastUpload >= UPLOAD_INTERVAL_MS) {
        lastUpload = millis();
        uploadImage();  // Foto + buzzer response dari Laravel
    }

    // LED blinking jika alarm aktif (APD tidak lengkap)
    if (alarmActive) {
        unsigned long now = millis();
        if (now - lastBlinkMs >= 300) {
            lastBlinkMs = now;
            blinkState = !blinkState;
            if (blinkState) {
                ledRed();      // Merah
            } else {
                ledOff();      // Mati
            }
        }
    }
}
