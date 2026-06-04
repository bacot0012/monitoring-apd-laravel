<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CameraSetting;

class CameraSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus setting lama jika ada
        CameraSetting::truncate();

        // Tambah Frame 1 - ESP32-CAM lokal
        CameraSetting::create([
            'frame_name' => 'frame1',
            'ip' => '192.168.0.19',
            'port' => 81,
            'enabled' => true,
        ]);

        // Tambah Frame 2 (jika ada second camera)
        CameraSetting::create([
            'frame_name' => 'frame2',
            'ip' => '192.168.0.20',  // Ganti dengan IP camera kedua jika ada
            'port' => 81,
            'enabled' => false,  // Disable dulu jika belum ada
        ]);

        \Log::info('[SEEDER] CameraSetting seeded successfully');
    }
}
