<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialProviderSetting extends Model
{
    protected $fillable = ['provider_key', 'environment', 'key', 'value', 'is_encrypted', 'is_active'];
    protected $casts = ['is_encrypted' => 'boolean', 'is_active' => 'boolean'];
}
