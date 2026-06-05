<?php

namespace Fanzly\SocialManager\Http\Controllers\Api;

use Fanzly\SocialManager\Http\Resources\SocialPostResource;
use Fanzly\SocialManager\Models\SocialPost;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){ return SocialPostResource::collection(SocialPost::latest()->paginate(20)); }
    public function store(Request $request){ $post=SocialPost::create($request->validate(['social_account_id'=>'required|integer','provider_key'=>'required','type'=>'nullable','caption'=>'nullable','title'=>'nullable','scheduled_at'=>'nullable|date','status'=>'nullable'])); return new SocialPostResource($post); }
    public function show(SocialPost $post){ return new SocialPostResource($post); }
}
