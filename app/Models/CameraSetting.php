<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CameraSetting extends Model
{
    use HasFactory;

    protected $fillable = ['frame_name', 'camera_type', 'ip', 'port', 'usb_device_path', 'enabled'];
}
