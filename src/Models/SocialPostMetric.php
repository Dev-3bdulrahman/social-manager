<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialPostMetric extends Model
{
    protected $fillable = ['social_post_id','views','likes','comments','shares','saves','watch_time','ctr','raw','collected_at'];
    protected $casts = ['raw' => 'array', 'collected_at' => 'datetime'];
}
