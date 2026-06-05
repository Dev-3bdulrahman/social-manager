<?php
namespace Fanzly\SocialManager\Http\Controllers\Admin;
use Illuminate\Routing\Controller;
use Fanzly\SocialManager\Models\SocialWorkspace; use Illuminate\Http\Request; use Illuminate\Support\Str;
class WorkspaceController extends Controller { public function index(){ $workspaces=SocialWorkspace::query()->latest()->paginate(20); return view('social-manager::admin.workspaces.index', compact('workspaces')); } public function store(Request $request){ $data=$request->validate(['name'=>['required','string','max:160'],'plan'=>['required','string','max:60'],'monthly_posts_limit'=>['required','integer','min:1'],'monthly_ai_credits'=>['required','integer','min:0']]); $data['owner_id']=$request->user()?->getAuthIdentifier(); $data['slug']=Str::slug($data['name']).'-'.Str::lower(Str::random(5)); SocialWorkspace::query()->create($data); return back()->with('status','تم إنشاء مساحة العمل.'); } }
