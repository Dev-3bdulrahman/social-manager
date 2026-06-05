<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialPlugin extends Model
{
    protected $fillable = ['key','name','version','service_provider','manifest','is_enabled']; protected $casts=['manifest'=>'array','is_enabled'=>'boolean'];
}
