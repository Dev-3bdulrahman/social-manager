<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialAiUsage;
class UsageController extends Controller { public function index(){ $usages=SocialAiUsage::query()->latest()->paginate(40); $total=SocialAiUsage::sum('credits'); return view('social-manager::admin.usage.index', compact('usages','total')); } }
