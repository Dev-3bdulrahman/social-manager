<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialInboxMessage extends Model { protected $fillable=['social_account_id','provider_key','provider_message_id','type','from_name','from_handle','body','permalink','status','payload','provider_created_at']; protected $casts=['payload'=>'array','provider_created_at'=>'datetime']; public function account(){ return $this->belongsTo(SocialAccount::class,'social_account_id'); } }
