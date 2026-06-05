<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialWebhookEvent extends Model { protected $fillable=['provider_key','event_type','signature','headers','payload','status','error_message','processed_at']; protected $casts=['headers'=>'array','payload'=>'array','processed_at'=>'datetime']; }
