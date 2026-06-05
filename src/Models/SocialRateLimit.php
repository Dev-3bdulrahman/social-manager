<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialRateLimit extends Model { protected $fillable=['provider_key','bucket','limit','used','resets_at']; protected $casts=['resets_at'=>'datetime']; }
