<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialBrandVoice;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class BrandVoiceController extends Controller
{
    public function index(){ return view('social-manager::admin.brand-voices.index', ['voices'=>SocialBrandVoice::latest()->paginate(20)]); }
    public function store(Request $r){ SocialBrandVoice::create($r->validate(['name'=>'required','tone'=>'nullable','language'=>'nullable','description'=>'nullable','is_default'=>'nullable'])); return back()->with('success','Brand voice saved.'); }
}
