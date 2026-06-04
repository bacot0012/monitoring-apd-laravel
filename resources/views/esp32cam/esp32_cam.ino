
/**
 * =============================================================
 *  APD Monitoring – ESP32-CAM Firmware
 *  Board  : AI Thinker ESP32-CAM
 *  Port   : 81  (sesuai konfigurasi Laravel)
 *
 *  Endpoint yang disediakan:
 *    GET  /stream        → MJPEG live stream
 *    GET  /capture       → snapshot JPEG tunggal
 *    POST /alarm         → aktifkan buzzer + LED merah (saat APD lengkap)
 *    POST /alarm/clear   → matikan alarm (saat APD tidak lengkap)
 *    GET  /buzzer/status → status buzzer (JSON)
 *    POST /buzzer/mute   → mute/unmute buzzer
 *
 *  ALARM LOGIC:
 *    • alarm: true (missing_count=0)  → APD LENGKAP → Bunyi buzzer + LED merah berkedip
 *    • alarm: false (missing_count>0) → APD TIDAK LENGKAP → LED hijau, buzzer mati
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
 *    Upload Speed: 115200  (pakai adapter FTDI/CH340, GPIO 0 ke GND saat upload)
 * =============================================================
 */

#include "esp_camera.h"
#include <WiFi.h>
#include <WebServer.h>
#include <ArduinoJson.h>

// ============================================================
//  KONFIGURASI – sesuaikan sebelum upload
// ============================================================
const char* WIFI_SSID      = "Apa";
const char* WIFI_PASS      = "10203040508";

// IP server Laravel di jaringan lokal
const char* LARAVEL_HOST   = "10.19.130.177";
const uint16_t LARAVEL_PORT = 80;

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
// Saat ledcAttach() dipanggil, core v3.x auto-assign channel internal
// tapi kita paksa timer 1 lewat esp_ledc API setelah attach jika perlu.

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

// Beep pendek non-blocking (hanya dipakai saat startup/test)
void beep(uint16_t ms = 200) {
    buzzerOn();
    delay(ms);
    buzzerOff();
}

// ============================================================
//  ALARM CONTROL
// ============================================================
void activateAlarm(int completeCount = 0) {
    alarmActive  = true;
    alarmStartMs = millis();
    lastBlinkMs  = 0;
    blinkState   = false;
    buzzerOn();
    ledRed();
    Serial.printf("[ALARM] AKTIF — %d APD lengkap terdeteksi (Selamat!)\n", completeCount);
}

void deactivateAlarm() {
    alarmActive = false;
    buzzerOff();
    ledGreen();
    Serial.println("[ALARM] Dimatikan");
    delay(500);
    ledOff();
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
const uint16_t FRAME_INTERVAL_MS = 50;  // ~20 fps

void handleStream() {
    // Tolak koneksi streaming baru jika sudah ada yang aktif
    if (streamActive) {
        server.send(503, "text/plain", "Stream sedang digunakan");
        return;
    }

    streamClient = server.client();
    streamClient.setTimeout(5);

    // Kirim HTTP header multipart
    streamClient.print("HTTP/1.1 200 OK\r\n");
    streamClient.print("Content-Type: multipart/x-mixed-replace; boundary=frame\r\n");
    streamClient.print("Access-Control-Allow-Origin: *\r\n");
    streamClient.print("Cache-Control: no-cache\r\n");
    streamClient.print("Connection: close\r\n");
    streamClient.print("\r\n");

    streamActive  = true;
    lastFrameMs   = 0;
    Serial.println("[STREAM] Client terhubung: " + streamClient.remoteIP().toString());
}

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

    server.sendHeader("Content-Type",   "image/jpeg");
    server.sendHeader("Content-Length", String(fb->len));
    server.send_P(200, "image/jpeg", (const char*)fb->buf, fb->len);

    esp_camera_fb_return(fb);
}

// ============================================================
//  ROUTE: POST /alarm
//  Body JSON: {"alarm":true,"missing_count":0,"detected_count":N,"led":true}
//  missing_count=0 → APD lengkap → alarm bunyi (selamat!)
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

    // APD lengkap: alarm bunyi
    int detectedCount = 0;
    if (!err && doc.containsKey("detected_count")) {
        detectedCount = (int)doc["detected_count"];
    }

    activateAlarm(detectedCount);

    String json = "{\"status\":\"alarm\",\"detected_count\":";
    json += detectedCount;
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
    // Core v3.x: ledcAttach auto-pilih channel yang belum dipakai
    ledcAttach(PIN_BUZZER, BUZZER_FREQ_HZ, BUZZER_RESOLUTION);
    buzzerOff();

    // --- WIFI ---
    Serial.printf("[WiFi] Menghubungkan ke '%s'", WIFI_SSID);
    WiFi.begin(WIFI_SSID, WIFI_PASS);
    while (WiFi.status() != WL_CONNECTED) {
        delay(500);
        Serial.print(".");
    }
    Serial.println();
    Serial.print("[WiFi] Terhubung! IP: ");
    Serial.println(WiFi.localIP());

    // --- WEB SERVER ROUTES ---
    server.on("/stream",        HTTP_GET,     handleStream);
    server.on("/capture",       HTTP_GET,     handleCapture);
    server.on("/alarm",         HTTP_POST,    handleAlarmPost);
    server.on("/alarm",         HTTP_OPTIONS, handleOptions);
    server.on("/alarm/clear",   HTTP_POST,    handleAlarmClear);
    server.on("/alarm/clear",   HTTP_OPTIONS, handleOptions);
    server.on("/buzzer/status", HTTP_GET,     handleBuzzerStatus);
    server.on("/buzzer/mute",   HTTP_POST,    handleBuzzerMute);
    server.on("/buzzer/mute",   HTTP_OPTIONS, handleOptions);
    server.onNotFound(handleNotFound);
    server.begin();

    Serial.println("[SERVER] Berjalan di port 81");
    String ip = WiFi.localIP().toString();
    Serial.printf("  /stream        → http://%s:81/stream\n",  ip.c_str());
    Serial.printf("  /capture       → http://%s:81/capture\n", ip.c_str());
    Serial.printf("  /alarm         → http://%s:81/alarm\n",   ip.c_str());
    Serial.printf("  /buzzer/status → http://%s:81/buzzer/status\n", ip.c_str());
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
//  LOOP
// ============================================================
void loop() {
    server.handleClient();

    // --- Non-blocking MJPEG frame pump ---
    if (streamActive) {
        if (!streamClient.connected()) {
            streamActive = false;
            streamClient.stop();
            Serial.println("[STREAM] Client terputus");
        } else {
            unsigned long now = millis();
            if (now - lastFrameMs >= FRAME_INTERVAL_MS) {
                lastFrameMs = now;
                camera_fb_t* fb = esp_camera_fb_get();
                if (fb) {
                    streamClient.print("--frame\r\n");
                    streamClient.print("Content-Type: image/jpeg\r\n");
                    streamClient.printf("Content-Length: %u\r\n\r\n", fb->len);
                    streamClient.write(fb->buf, fb->len);
                    streamClient.print("\r\n");
                    esp_camera_fb_return(fb);
                } else {
                    Serial.println("[STREAM] Gagal ambil frame");
                }
            }
        }
    }

    // --- Auto-timeout alarm ---
    if (alarmActive && (millis() - alarmStartMs >= ALARM_TIMEOUT_MS)) {
        Serial.println("[ALARM] Auto-timeout, mematikan alarm");
        deactivateAlarm();
    }

    // --- Kedip merah non-blocking saat alarm aktif ---
    if (alarmActive) {
        unsigned long now = millis();
        if (now - lastBlinkMs >= 400) {
            lastBlinkMs = now;
            blinkState  = !blinkState;
            blinkState ? ledRed() : ledOff();
        }
    }
}
