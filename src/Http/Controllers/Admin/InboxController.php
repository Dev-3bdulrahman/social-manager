<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialInboxMessage;
class InboxController extends Controller { public function index(){ $messages=SocialInboxMessage::query()->with('account')->latest()->paginate(30); return view('social-manager::admin.inbox.index', compact('messages')); } public function resolve(SocialInboxMessage $message){ $message->update(['status'=>'resolved']); return back()->with('status','تم إغلاق الرسالة.'); } }
