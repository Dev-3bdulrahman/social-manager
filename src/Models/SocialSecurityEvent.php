<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialSecurityEvent extends Model
{
    protected $fillable = ['workspace_id','user_id','event','ip','user_agent','metadata']; protected $casts=['metadata'=>'array'];
}
