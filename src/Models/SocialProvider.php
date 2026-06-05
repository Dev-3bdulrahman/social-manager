<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialProvider extends Model
{
    protected $fillable = ['key', 'name', 'driver_class', 'is_enabled', 'features', 'config_schema'];
    protected $casts = ['is_enabled' => 'boolean', 'features' => 'array', 'config_schema' => 'array'];
}
