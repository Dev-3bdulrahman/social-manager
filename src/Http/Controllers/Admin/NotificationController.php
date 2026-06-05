<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialNotification;
class NotificationController extends Controller { public function index(){ $notifications=SocialNotification::query()->latest()->paginate(30); return view('social-manager::admin.notifications.index', compact('notifications')); } public function markRead(SocialNotification $notification){ $notification->markRead(); return back()->with('status','تم تعليم الإشعار كمقروء.'); } }
