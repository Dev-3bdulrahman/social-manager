<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialAiPrompt;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    public function index(){ return view('social-manager::admin.prompts.index', ['prompts'=>SocialAiPrompt::latest()->paginate(20)]); }
    public function create(){ return view('social-manager::admin.prompts.form', ['prompt'=>new SocialAiPrompt()]); }
    public function store(Request $request){ SocialAiPrompt::create($this->data($request)); return redirect()->route('social-manager.admin.prompts.index')->with('success','Prompt saved.'); }
    public function edit(SocialAiPrompt $prompt){ return view('social-manager::admin.prompts.form', compact('prompt')); }
    public function update(Request $request, SocialAiPrompt $prompt){ $prompt->update($this->data($request)); return back()->with('success','Prompt updated.'); }
    protected function data(Request $r): array { return $r->validate(['key'=>'required','name'=>'required','type'=>'required','system_prompt'=>'nullable','user_prompt_template'=>'required','default_ai_provider'=>'nullable','default_model'=>'nullable','is_active'=>'nullable']); }
}
