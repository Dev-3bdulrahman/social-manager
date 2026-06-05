<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialApiKey;
use Fanzly\SocialManager\Models\SocialSecurityEvent;
use Fanzly\SocialManager\Services\Security\SocialSecurityService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function index(){ return view('social-manager::admin.security.index', ['keys'=>SocialApiKey::latest()->paginate(20), 'events'=>SocialSecurityEvent::latest()->limit(50)->get()]); }
    public function store(Request $r, SocialSecurityService $security){ $result=$security->createApiKey($r->validate(['name'=>'required'])['name']); return back()->with('plain_text_token', $result['plain_text_token']); }
}
