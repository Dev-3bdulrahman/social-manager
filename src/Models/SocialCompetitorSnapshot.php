<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialCompetitorSnapshot extends Model
{
    protected $fillable = ['competitor_id','top_posts','metrics','hashtags','raw','captured_at']; protected $casts=['top_posts'=>'array','metrics'=>'array','hashtags'=>'array','raw'=>'array','captured_at'=>'datetime'];
}
