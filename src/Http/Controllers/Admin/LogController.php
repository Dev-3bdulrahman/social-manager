<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialActivityLog;
class LogController extends Controller { public function index(){ $logs=SocialActivityLog::query()->latest()->paginate(40); return view('social-manager::admin.logs.index', compact('logs')); } }
