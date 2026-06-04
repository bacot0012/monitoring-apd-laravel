<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetectionResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'detected_total',
        'missing_count',
        'alarm',
        'source',
        'frame_name',
        'photo_path',
        'detected_labels',
        'missing_labels',
        'detected_map',
        'model',
        'captured_at',
        'apd_monitoring_id',
        'image_snapshot_path',
        'detections',
        'detection_time',
        'is_compliant',
    ];

    protected $casts = [
        'alarm' => 'boolean',
        'detected_labels' => 'array',
        'missing_labels' => 'array',
        'detected_map' => 'array',
        'captured_at' => 'datetime',
        'detections' => 'array',
        'detection_time' => 'datetime',
        'is_compliant' => 'boolean',
    ];

    public function apdMonitoring()
    {
        return $this->belongsTo(ApdMonitoring::class);
    }
}
