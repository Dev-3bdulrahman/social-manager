<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialWorkspaceUser extends Model { protected $fillable=['social_workspace_id','user_id','role','permissions']; protected $casts=['permissions'=>'array']; public function workspace(){ return $this->belongsTo(SocialWorkspace::class,'social_workspace_id'); } }
