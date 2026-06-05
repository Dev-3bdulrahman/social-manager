<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialKnowledgeDocument;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    public function index(){ return view('social-manager::admin.knowledge.index', ['documents'=>SocialKnowledgeDocument::latest()->paginate(20)]); }
    public function store(Request $r){ SocialKnowledgeDocument::create($r->validate(['title'=>'required','type'=>'nullable','source_url'=>'nullable','content'=>'nullable','is_active'=>'nullable'])); return back()->with('success','Knowledge document saved.'); }
}
