<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAiPrompt extends Model
{
    protected $fillable = ['workspace_id','key','name','type','system_prompt','user_prompt_template','schema','default_ai_provider','default_model','is_active']; protected $casts=['schema'=>'array','is_active'=>'boolean'];
}
