<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Models\SocialPost;
use Fanzly\SocialManager\Models\SocialPostMetric;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $totals = SocialPostMetric::query()->selectRaw('SUM(views) views, SUM(likes) likes, SUM(comments) comments, SUM(shares) shares, SUM(saves) saves')->first();
        $byProvider = SocialPost::query()->select('provider_key', DB::raw('count(*) as posts'))->groupBy('provider_key')->orderByDesc('posts')->get();
        $latest = SocialPost::query()->with(['account','latestMetric'])->where('status', 'published')->latest('published_at')->limit(20)->get();
        return view('social-manager::admin.analytics.index', compact('totals', 'byProvider', 'latest'));
    }
}
