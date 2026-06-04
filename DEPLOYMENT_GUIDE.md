# ESP32-CAM APD Monitoring - Deployment Guide

## 📋 Pre-Deployment Checklist

### Hardware Verification
- [ ] ESP32-CAM board with AI Thinker board selected
- [ ] FTDI/CH340 USB adapter for serial programming
- [ ] Jumper wire to GPIO 0 (for bootloader mode)
- [ ] Buzzer wired to GPIO 14 with 100Ω resistor
- [ ] RGB LED wired (R→GPIO13, G→GPIO15, B→GPIO2, GND common)
- [ ] ESP32 static IP configured: 192.168.0.19/255.255.255.0

### Software Requirements
- Arduino IDE 2.0+
- ESP32 board package version 2.0.0+ (supports LEDC 3.x API)
- Libraries installed:
  - ArduinoJson (by Benoit Blanchon, v6.x+)
  - esp-camera
  - WiFiClientSecure (built-in)

### Laravel Setup
- Laravel 10+ installed on rumahweb hosting
- Database migrated with APD monitoring tables
- YOLO detection scripts working on /yolo-server/
- HTTPS certificate installed (self-signed or commercial)

---

## 🔧 Firmware Upload Steps

### 1. Prepare Arduino IDE

**Board Selection:**
```
Arduino IDE → Tools → Board → AI Thinker ESP32-CAM
```

**Board Configuration:**
| Setting | Value |
|---------|-------|
| CPU Freq | 80 MHz |
| Flash Freq | 80 MHz |
| Flash Mode | QIO |
| Flash Size | 4MB |
| Partition Scheme | Huge APP (3MB No OTA / 1MB SPIFFS) |
| Upload Speed | 115200 |
| Port | COM# (your USB adapter) |

### 2. Enter Bootloader Mode

1. Connect ESP32-CAM via USB adapter to computer
2. Connect GPIO 0 to GND (hold in bootloader mode)
3. Press EN (Reset) button
4. **Do NOT release GPIO 0 until upload starts**
5. Release GPIO 0 once you see "Connecting........_____" in Arduino IDE

### 3. Upload Firmware

```
File → Upload  (Ctrl+U)
```

**Expected Output:**
```
Connecting......______________
Uploading sketch data
Writing at 0x00001000...
Writing at 0x00008000...
[====== 100% ======] 

Hard resetting via RTS pin...
```

### 4. Verify Serial Output

1. Open Serial Monitor (115200 baud)
2. Press EN button to restart ESP32
3. Expected boot sequence:
   ```
   ========================================
     APD Monitoring — ESP32-CAM Firmware
   ========================================
   [CAMERA] Initialized OK
   [WiFi] Menghubungkan ke 'TP-LINK_B28BC0' dengan Static IP
   [WiFi] Static IP dikonfigurasi: 192.168.0.19
   [WiFi] Terhubung! IP: 192.168.0.19
   [SERVER] Berjalan di port 81 (SIMPLIFIED MODE)
     /capture          → http://192.168.0.19:81/capture
     /alarm            → http://192.168.0.19:81/alarm (POST)
     /alarm/clear      → http://192.168.0.19:81/alarm/clear (POST)
   ========================================
   [BOOT] Sistem siap!
   ```

---

## 🚀 Laravel Deployment

### 1. Update Environment

```bash
# .env (on rumahweb hosting)
APP_ENV=production
APP_DEBUG=false

LARAVEL_HOST=airnavmonitoring.my.id
LARAVEL_PORT=443
HTTPS_ENABLED=true
```

### 2. Run Database Seeders

```bash
# SSH to rumahweb hosting
php artisan db:seed --class=CameraSettingSeeder
```

Expected output:
```
Seeding: CameraSettingSeeder
Seeded:  CameraSettingSeeder (123.45ms)
Database seeding completed successfully.
```

### 3. Verify API Routes

```bash
php artisan route:list | grep -E "upload-camera|latest-photo"
```

Expected routes:
```
POST   /api/upload-camera .................. detection.upload
GET    /api/latest-photo ................... detection.latest-photo
GET    /api/latest-photo-meta .............. detection.latest-photo-meta
```

### 4. Check File Permissions

```bash
# Storage folder must be writable
chmod -R 755 storage/
chmod -R 755 storage/app/photos/

# Ensure YOLO detection script is executable
chmod +x yolo-server/detect.py
```

---

## ✅ End-to-End Testing

### Test 1: ESP32 → Laravel Upload

**Monitor serial output:**
```
[UPLOAD] Mengirim frame1 ke HTTPS airnavmonitoring.my.id:443/api/upload-camera
[UPLOAD] HTTP Response: 200
[UPLOAD] ✓ frame1 uploaded OK (HTTP 200)
[ALARM] APD TIDAK LENGKAP! Buzzer ON (missing: 2)
```

**Check Laravel logs:**
```bash
tail -f storage/logs/laravel.log | grep "DetectionController\|YOLO"
```

Expected:
```
[YYYY-MM-DD HH:MM:SS] DetectionController: Upload received for frame1
[YYYY-MM-DD HH:MM:SS] DetectionController: YOLO detected 5 items, missing 2
[YYYY-MM-DD HH:MM:SS] DetectionController: Storing result with missing_count=2
```

### Test 2: Photo Display on Dashboard

**URL:** https://airnavmonitoring.my.id/dashboard

1. Open browser → Dashboard
2. Wait 3-5 seconds for first photo to appear
3. Verify:
   - [ ] Photo appears in Frame 1 section
   - [ ] Photo refreshes every 2 seconds
   - [ ] Detection results shown (missing items, count)
   - [ ] Status indicator changes (red = incomplete, green = complete)

### Test 3: Buzzer Trigger

**Scenario: APD incomplete**
1. Capture with missing items
2. YOLO detects: missing_count > 0
3. Expected: Buzzer sounds within 3 seconds (next upload cycle)
4. Serial output: `[ALARM] APD TIDAK LENGKAP! Buzzer ON`

**Scenario: APD complete**
1. Capture with all items present
2. YOLO detects: missing_count = 0
3. Expected: Buzzer silent, LED green
4. Serial output: `[ALARM] APD LENGKAP! Buzzer OFF`

### Test 4: Stress Test (10 uploads)

Run for 30 seconds and monitor:
- [ ] No memory leaks on ESP32 (RAM stable)
- [ ] No dropped photos on Laravel (consecutive uploads)
- [ ] Dashboard responsive (no lag in photo updates)
- [ ] Buzzer correctly triggers on each detection change

---

## 🐛 Troubleshooting

### Issue: "ledcSetup was not declared"
**Solution:** Ensure ESP32 board package v2.0.0+
```
Arduino IDE → Boards Manager → search "esp32" → update to latest
```

### Issue: "Failed to connect to HTTPS"
**Solutions:**
1. Check WiFi credentials in firmware config
2. Verify SSL certificate on rumahweb hosting is valid
3. Try accessing Laravel directly in browser to test HTTPS
4. Check firewall rules on hosting (port 443 open)

### Issue: "No photos appearing on dashboard"
**Debug steps:**
1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Verify API endpoint responds: `curl -v https://airnavmonitoring.my.id/api/latest-photo?frame=frame1`
3. Check photo storage: `ls -la storage/app/photos/`
4. Monitor ESP32 serial output for upload errors

### Issue: "Buzzer not sounding"
**Debug steps:**
1. Test buzzer manually: upload firmware and check serial for `[ALARM] APD TIDAK LENGKAP!`
2. Verify GPIO 14 wiring and buzzer polarity
3. Check current draw (buzzer + resistor should draw ~100mA max)
4. Monitor detection response: ensure missing_count is being parsed correctly

### Issue: "ESP32 keeps rebooting"
**Possible causes:**
1. Low power (use 5V/2A USB adapter minimum)
2. Camera initialization failure (check camera connection, JTAG pins)
3. Memory exhaustion (reduce buffer sizes or restart Arduino IDE)

---

## 📊 Monitoring & Maintenance

### Daily Checks
- [ ] Dashboard loads within 2 seconds
- [ ] Photos display with current timestamp
- [ ] Buzzer activates when APD incomplete
- [ ] No error logs in Laravel storage/logs/

### Weekly Maintenance
- [ ] Review detection accuracy (false positives/negatives)
- [ ] Clear old photos: `rm storage/app/photos/*.jpg` (if storage full)
- [ ] Monitor database size: `SELECT COUNT(*) FROM detection_results;`
- [ ] Check ESP32 free memory: serial monitor output `Free heap: X bytes`

### Monthly Tasks
- [ ] Update YOLO model if needed
- [ ] Review and optimize detection thresholds
- [ ] Backup detection database
- [ ] Update Laravel dependencies: `composer update`

---

## 🎯 Success Criteria

✅ **System is ready when:**
1. ESP32 boots without errors (serial monitor shows "Sistem siap!")
2. Photos upload every 3 seconds (Laravel logs show HTTP 200)
3. Dashboard displays photo with 2-second refresh
4. Buzzer sounds when APD incomplete detected
5. LED indicators working (green/red based on status)
6. Zero memory leaks after 1 hour continuous operation

---

## 📝 Notes

- HTTPS uses `setInsecure()` (bypasses SSL verification) — for production, implement certificate pinning
- Buzzer now activates on **incomplete** APD (opposite of original logic per user request)
- Photos stored in Laravel `storage/app/photos/` with 30-day auto-cleanup recommended
- Frame 2 support planned for future (duplicate ESP32 with IP 192.168.0.20)
