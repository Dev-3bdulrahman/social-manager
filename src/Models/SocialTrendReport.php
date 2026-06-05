<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialTrendReport extends Model
{
    protected $fillable = ['workspace_id','country','niche','provider_key','keywords','data','recommendations','generated_at']; protected $casts=['keywords'=>'array','data'=>'array','recommendations'=>'array','generated_at'=>'datetime'];
}
