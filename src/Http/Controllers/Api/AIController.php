<?php

namespace Fanzly\SocialManager\Http\Controllers\Api;

use Fanzly\SocialManager\Services\AI\AIManager;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function generate(Request $request, AIManager $ai){ return response()->json(['data'=>$ai->generate($request->all(), $request->input('provider'))]); }
}
