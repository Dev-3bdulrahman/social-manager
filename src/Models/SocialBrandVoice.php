<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialBrandVoice extends Model
{
    protected $fillable = ['workspace_id','name','tone','language','description','dos','donts','is_default']; protected $casts=['dos'=>'array','donts'=>'array','is_default'=>'boolean'];
}
