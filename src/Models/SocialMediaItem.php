<?php
namespace Fanzly\SocialManager\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
class SocialMediaItem extends Model { protected $fillable=['user_id','social_workspace_id','disk','path','original_name','mime_type','size','width','height','duration','type','tags','variants']; protected $casts=['tags'=>'array','variants'=>'array']; public function url(): string { return Storage::disk($this->disk)->url($this->path); } }
