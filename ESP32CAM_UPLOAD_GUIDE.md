# 📱 Panduan Upload Firmware ESP32-CAM

**Domain:** `airnavmonitoring.my.id:80`  
**IP ESP32-CAM:** `10.104.214.54`  
**WiFi:** `mywifi` / `10203040504`

---

## ✅ Hardware yang Diperlukan

- ✅ **ESP32-CAM Module** (AI Thinker)
- ✅ **USB-to-Serial Adapter** (CH340 atau FTDI)
- ✅ **Kabel Micro USB** atau **jumper wires** (5V, GND, TX, RX)
- ✅ **Power Supply 5V** (minimal 1A)
- ✅ **Breadboard** (optional, untuk kemudahan)

---

## 📥 Step 1: Install Arduino IDE & Libraries

### 1.1 Download Arduino IDE
- Download dari: https://www.arduino.cc/en/software
- Install dan jalankan

### 1.2 Setup Board Manager
1. Buka **File** → **Preferences**
2. Cari field **"Additional Boards Manager URLs"**
3. Paste URL ini:
   ```
   https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json
   ```
4. Klik **OK**

### 1.3 Install ESP32 Board
1. Buka **Tools** → **Board** → **Boards Manager**
2. Cari **esp32** (by Espressif Systems)
3. Klik **Install** (tunggu 2-3 menit)

### 1.4 Install ArduinoJson Library
1. Buka **Tools** → **Manage Libraries**
2. Cari **ArduinoJson** (by Benoit Blanchon)
3. Klik **Install**

---

## 🔧 Step 2: Siapkan Hardware

### Wiring USB-to-Serial Adapter ke ESP32-CAM:

| USB Adapter | ESP32-CAM |
|-------------|-----------|
| 5V          | 5V        |
| GND         | GND       |
| TX          | U0R (RX)  |
| RX          | U0T (TX)  |

**PENTING:** Sebelum upload, hubungkan **GPIO 0 ke GND** untuk masuk mode flash

### Cara memasang GPIO 0:
1. Gunakan jumper wire atau pin header
2. Tancapkan ke **pin GPIO 0** dan **GND** bersamaan
3. Tahan selama upload

---

## 🖥️ Step 3: Buka Firmware & Setup Compiler

1. Buka Arduino IDE
2. Buka file: **`esp32cam-firmware/esp32cam_apd_monitor/esp32cam_apd_monitor.ino`**
3. Setup Board Settings:
   - **Tools → Board** → pilih **AI Thinker ESP32-CAM**
   - **Tools → Partition Scheme** → pilih **Huge APP (3MB No OTA / 1MB SPIFFS)**
   - **Tools → Flash Frequency** → pilih **80MHz**
   - **Tools → Upload Speed** → pilih **115200**
   - **Tools → Port** → pilih port USB adapter Anda (ex: COM3, /dev/ttyUSB0)

---

## 📤 Step 4: Upload Firmware

1. **Hubungkan ESP32-CAM** ke USB adapter:
   - Pin 5V → 5V
   - Pin GND → GND
   - Pin U0R → TX
   - Pin U0T → RX

2. **Tahan GPIO 0 ke GND** (mode flash)

3. **Click tombol Upload** di Arduino IDE

4. Tunggu sampai selesai (±30 detik), akan terlihat:
   ```
   esptool.py v4.x
   ...
   Leaving...
   Hard resetting via RTS pin...
   ```

5. **Lepas pin GPIO 0** dari GND

6. **Reset ESP32-CAM** dengan tekan reset button atau disconnect/reconnect power

---

## 📡 Step 5: Verifikasi Koneksi

1. Buka **Tools → Serial Monitor**
2. Set baud rate ke **115200**
3. Tunggu output:
   ```
   ========================================
     APD Monitoring — ESP32-CAM Firmware
   ========================================
   [WiFi] Menghubungkan ke 'mywifi' dengan Static IP
   [WiFi] Static IP dikonfigurasi: 10.104.214.54
   .........
   [WiFi] Terhubung! IP: 10.104.214.54
   [Server] Starting webserver on port 81
   ```

4. Jika sudah terlihat **"Terhubung!"**, upload **BERHASIL** ✅

---

## 🎬 Step 6: Akses Stream

Buka browser, akses URL berikut (ganti IP jika berbeda):

- **Lihat Live Stream MJPEG:**
  ```
  http://10.104.214.54:81/stream
  ```

- **Ambil Snapshot JPEG:**
  ```
  http://10.104.214.54:81/capture
  ```

- **Aktifkan Alarm Buzzer:**
  ```
  POST http://10.104.214.54:81/alarm
  ```

- **Cek Status Buzzer:**
  ```
  http://10.104.214.54:81/buzzer/status
  ```

---

## 🔧 Troubleshooting

### ❌ "Port COM tidak muncul"
- Cek USB adapter driver (CH340 atau FTDI)
- Coba port USB lain
- Restart Arduino IDE

### ❌ "esptool.py: command not found"
- Gunakan Arduino IDE built-in uploader
- Pastikan Tools → Board sudah di-setup

### ❌ "WiFi koneksi gagal"
- Verifikasi SSID: `mywifi` dan password: `10203040504` benar
- Periksa apakah WiFi support 2.4GHz (ESP32 tidak support 5GHz)
- Restart router WiFi

### ❌ "Stream tidak muncul di browser"
- Periksa IP address di Serial Monitor
- Update URL di dashboard: [dashboard.blade.php](resources/views/dashboard.blade.php) baris ~700
- Cek firewall PC/router apakah blocking port 81

---

## 📍 Integrasi ke Dashboard Laravel

Update URL di dashboard Anda di halaman `/dashboard`:

```javascript
// Frame 1
<input id="esp32Frame1Input" value="http://10.104.214.54:81/stream">

// Frame 2 (jika ada 2 ESP32)
<input id="esp32Frame2Input" value="http://10.104.214.54:81/stream">
```

Atau gunakan tombol **Save** yang sudah ada di UI dashboard.

---

## 📊 Endpoint Referensi

| Endpoint | Metode | Deskripsi |
|----------|--------|-----------|
| `/stream` | GET | MJPEG live stream |
| `/capture` | GET | JPEG snapshot |
| `/alarm` | POST | Aktifkan buzzer + LED merah |
| `/alarm/clear` | POST | Matikan alarm |
| `/buzzer/status` | GET | Status buzzer (JSON) |
| `/buzzer/mute` | POST | Mute/unmute buzzer |

---

## 🎯 Next Steps

1. ✅ Upload firmware
2. ✅ Verifikasi Serial Monitor
3. ✅ Test akses stream di browser
4. ✅ Update URL di dashboard Laravel
5. ✅ Mulai monitoring APD

---

**Dokumentasi dibuat:** 2026-06-01  
**Maintained by:** APD Monitoring System  
**Last updated:** 2026-06-01
