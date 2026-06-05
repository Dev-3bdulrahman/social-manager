<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialApiKey extends Model
{
    protected $fillable = ['workspace_id','user_id','name','prefix','token_hash','abilities','last_used_at','expires_at']; protected $casts=['abilities'=>'array','last_used_at'=>'datetime','expires_at'=>'datetime'];
}
