<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialCompetitor;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class CompetitorController extends Controller
{
    public function index(){ return view('social-manager::admin.competitors.index', ['competitors'=>SocialCompetitor::latest()->paginate(20)]); }
    public function store(Request $r){ SocialCompetitor::create($r->validate(['name'=>'required','provider_key'=>'nullable','profile_url'=>'required|url'])); return back()->with('success','Competitor saved.'); }
}
