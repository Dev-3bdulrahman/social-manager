<?php

namespace Fanzly\SocialManager\Http\Controllers\Api;

use Fanzly\SocialManager\Models\SocialPostMetric;
use Illuminate\Routing\Controller;

class AnalyticsController extends Controller
{
    public function index(){ return response()->json(['data'=>SocialPostMetric::latest()->paginate(50)]); }
}
