<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'position',
        'department',
        'photo_path',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function apdMonitorings()
    {
        return $this->hasMany(ApdMonitoring::class);
    }
}