<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialPost extends Model
{
    protected $fillable = ['user_id','social_account_id','provider_key','post_type','title','caption','media','hashtags','scheduled_at','published_at','provider_post_id','status','error_message','metadata','approval_status','approved_by','approved_at','retry_count','last_attempt_at','social_workspace_id'];
    protected $casts = ['media' => 'array', 'hashtags' => 'array', 'metadata' => 'array', 'scheduled_at' => 'datetime', 'published_at' => 'datetime', 'approved_at' => 'datetime', 'last_attempt_at' => 'datetime'];

    public function account() { return $this->belongsTo(SocialAccount::class, 'social_account_id'); }
    public function metrics() { return $this->hasMany(SocialPostMetric::class, 'social_post_id'); }
    public function latestMetric() { return $this->hasOne(SocialPostMetric::class, 'social_post_id')->latestOfMany('collected_at'); }
    public function logs() { return $this->morphMany(SocialActivityLog::class, 'loggable'); }

    public function scopeDue($query)
    {
        return $query->whereIn('status', ['approved', 'scheduled'])->whereNotNull('scheduled_at')->where('scheduled_at', '<=', now());
    }
}
