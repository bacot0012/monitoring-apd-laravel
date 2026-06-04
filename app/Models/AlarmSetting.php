<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlarmSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'target_frame',
        'missing_labels',
        'missing_labels_frame1',
        'missing_labels_frame2',
        'esp32_ip',
        'esp32_port',
        'enabled',
    ];

    protected $casts = [
        'missing_labels' => 'array',
        'missing_labels_frame1' => 'array',
        'missing_labels_frame2' => 'array',
        'enabled' => 'boolean',
    ];
}
