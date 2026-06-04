<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuzzerController extends Controller
{
    private const STATE_FILE = 'buzzer_state.json';

    public function status()
    {
        return response()->json([
            'muted' => $this->isMuted(),
        ]);
    }

    public function setMute(Request $request)
    {
        $request->validate([
            'muted' => ['required', 'boolean'],
        ]);

        $muted = filter_var($request->input('muted'), FILTER_VALIDATE_BOOLEAN);

        Storage::put(self::STATE_FILE, json_encode([
            'muted' => $muted,
            'updated_at' => now()->toIso8601String(),
        ]));

        return response()->json([
            'muted' => $muted,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    private function isMuted(): bool
    {
        if (!Storage::exists(self::STATE_FILE)) {
            return false;
        }

        $raw = Storage::get(self::STATE_FILE);
        $decoded = json_decode($raw, true);

        return (bool) data_get($decoded, 'muted', false);
    }
}
