<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialCompetitor extends Model
{
    protected $fillable = ['workspace_id','name','provider_key','profile_url','provider_account_id','metadata','last_synced_at']; protected $casts=['metadata'=>'array','last_synced_at'=>'datetime'];
}
