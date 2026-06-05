<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialTrendReport;
use Fanzly\SocialManager\Services\Intelligence\TrendEngineService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class TrendController extends Controller
{
    public function index(){ return view('social-manager::admin.trends.index', ['reports'=>SocialTrendReport::latest()->paginate(20)]); }
    public function store(Request $r, TrendEngineService $engine){ $data=$r->validate(['country'=>'nullable','niche'=>'nullable','provider_key'=>'nullable','keywords'=>'nullable']); $data['keywords']=array_filter(array_map('trim', explode(',', $data['keywords'] ?? ''))); $engine->createReport($data); return back()->with('success','Trend report generated.'); }
}
