<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialActivityLog extends Model
{
    protected $fillable = ['loggable_type','loggable_id','user_id','provider_key','level','event','message','context'];
    protected $casts = ['context' => 'array'];

    public function loggable()
    {
        return $this->morphTo();
    }
}
