<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAiProviderSetting extends Model
{
    protected $fillable = ['provider_key','key','value','is_encrypted']; protected $casts=['is_encrypted'=>'boolean'];
}
