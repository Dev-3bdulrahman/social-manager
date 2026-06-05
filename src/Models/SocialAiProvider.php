<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAiProvider extends Model
{
    protected $fillable = ['key','name','driver_class','config_schema','models','is_enabled']; protected $casts=['config_schema'=>'array','models'=>'array','is_enabled'=>'boolean'];
}
