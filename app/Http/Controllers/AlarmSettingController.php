<?php

namespace App\Http\Controllers;

use App\Models\AlarmSetting;
use Illuminate\Http\Request;

class AlarmSettingController extends Controller
{
    public function edit()
    {
        $setting = AlarmSetting::query()->first();

        if (!$setting) {
            $setting = AlarmSetting::create([
                'target_frame' => 'frame1',
                'missing_labels' => ['masker', 'rompi', 'sepatu', 'earmuff', 'helm'],
                'missing_labels_frame1' => ['masker', 'rompi', 'sepatu', 'helm'],
                'missing_labels_frame2' => ['earmuff'],
                'esp32_ip' => config('services.esp32_camera.ip'),
                'esp32_port' => (int) config('services.esp32_camera.port', 81),
                'enabled' => true,
            ]);
        }

        return view('alarm-settings', [
            'setting' => $setting,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'target_frame' => ['required', 'in:frame1,frame2'],
            'missing_labels' => ['required', 'array', 'min:1'],
            'missing_labels.*' => ['required', 'in:masker,rompi,sepatu,earmuff,helm'],
        ]);

        $setting = AlarmSetting::query()->firstOrNew();
        $setting->enabled = (bool) $request->boolean('enabled');
        $setting->target_frame = $validated['target_frame'];

        if ($validated['target_frame'] === 'frame1') {
            $setting->missing_labels_frame1 = array_values(array_unique($validated['missing_labels']));
            if (!is_array($setting->missing_labels_frame2) || empty($setting->missing_labels_frame2)) {
                $setting->missing_labels_frame2 = ['earmuff'];
            }
        } else {
            $setting->missing_labels_frame2 = array_values(array_unique($validated['missing_labels']));
            if (!is_array($setting->missing_labels_frame1) || empty($setting->missing_labels_frame1)) {
                $setting->missing_labels_frame1 = ['masker', 'rompi', 'sepatu', 'helm'];
            }
        }

        // Keep legacy field for backward compatibility
        $setting->missing_labels = array_values(array_unique(array_merge(
            is_array($setting->missing_labels_frame1) ? $setting->missing_labels_frame1 : [],
            is_array($setting->missing_labels_frame2) ? $setting->missing_labels_frame2 : []
        )));
        $setting->save();

        return redirect()
            ->route('alarm-settings.edit')
            ->with('success', 'Pengaturan alarm berhasil disimpan.');
    }
}
