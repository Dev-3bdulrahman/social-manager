<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialPost;
class ApprovalController extends Controller { public function index(){ $posts=SocialPost::query()->whereIn('status',['draft','pending_approval','rejected'])->latest()->paginate(20); return view('social-manager::admin.approvals.index', compact('posts')); } public function approve(SocialPost $post){ $post->update(['status'=>$post->scheduled_at?'scheduled':'approved','approval_status'=>'approved','approved_at'=>now()]); return back()->with('status','تم اعتماد المنشور.'); } public function reject(SocialPost $post){ $post->update(['status'=>'rejected','approval_status'=>'rejected']); return back()->with('status','تم رفض المنشور.'); } }
