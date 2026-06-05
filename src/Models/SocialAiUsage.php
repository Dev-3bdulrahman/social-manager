<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
class SocialAiUsage extends Model { protected $fillable=['user_id','social_workspace_id','provider','feature','credits','prompt_tokens','completion_tokens','metadata']; protected $casts=['metadata'=>'array']; }
