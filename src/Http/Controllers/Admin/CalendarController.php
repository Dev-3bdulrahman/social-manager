<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialPost; use Illuminate\Http\Request;
class CalendarController extends Controller { public function index(Request $request){ $from=$request->date('from') ?: now()->startOfMonth(); $to=$request->date('to') ?: now()->endOfMonth(); $posts=SocialPost::query()->with('account')->whereBetween('scheduled_at',[$from,$to])->orderBy('scheduled_at')->get(); return view('social-manager::admin.calendar.index', compact('posts','from','to')); } }
