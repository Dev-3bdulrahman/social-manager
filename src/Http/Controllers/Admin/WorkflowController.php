<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialWorkflow;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    public function index(){ return view('social-manager::admin.workflows.index', ['workflows'=>SocialWorkflow::latest()->paginate(20)]); }
    public function store(Request $r){ $data=$r->validate(['name'=>'required','trigger_event'=>'required','webhook_url'=>'nullable|url','is_enabled'=>'nullable']); $actions=filled($data['webhook_url']??null)?[['type'=>'webhook','url'=>$data['webhook_url']]]:[['type'=>'log']]; SocialWorkflow::create(['name'=>$data['name'],'trigger_event'=>$data['trigger_event'],'actions'=>$actions,'is_enabled'=>$r->boolean('is_enabled', true)]); return back()->with('success','Workflow saved.'); }
}
