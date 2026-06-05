<?php

namespace Fanzly\SocialManager\Models;

use Illuminate\Database\Eloquent\Model;

class SocialKnowledgeDocument extends Model
{
    protected $fillable = ['workspace_id','title','type','source_url','file_path','content','metadata','is_active']; protected $casts=['metadata'=>'array','is_active'=>'boolean'];
}
