<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialWorkspace extends Model { protected $fillable=['owner_id','name','slug','plan','monthly_posts_limit','monthly_ai_credits','settings']; protected $casts=['settings'=>'array']; public function users(){ return $this->hasMany(SocialWorkspaceUser::class); } }
