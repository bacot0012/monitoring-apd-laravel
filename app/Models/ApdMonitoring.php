<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApdMonitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'camera_id',
        'employee_id',
        'location',
        'shift_start',
        'shift_end',
        'overall_compliance',
    ];

    protected $casts = [
        'shift_start' => 'datetime',
        'shift_end' => 'datetime',
        'overall_compliance' => 'boolean',
    ];

    public function detectionResults()
    {
        return $this->hasMany(DetectionResult::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}