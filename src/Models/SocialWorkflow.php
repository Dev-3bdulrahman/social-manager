<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialWorkflow extends Model
{
    protected $fillable = ['workspace_id','name','trigger_event','conditions','actions','is_enabled']; protected $casts=['conditions'=>'array','actions'=>'array','is_enabled'=>'boolean'];
}
