@extends(config('social-manager.layout', 'layouts.app'))

@section(config('social-manager.content_section', 'content'))
<style>
.fsm-wrap{direction:rtl;max-width:1180px;margin:0 auto;padding:24px}.fsm-grid{display:grid;gap:16px}.fsm-grid-4{grid-template-columns:repeat(4,minmax(0,1fr))}.fsm-grid-3{grid-template-columns:repeat(3,minmax(0,1fr))}.fsm-card{background:rgba(18,18,30,.72);border:1px solid rgba(255,255,255,.08);border-radius:18px;padding:18px;box-shadow:0 18px 60px rgba(0,0,0,.18);backdrop-filter:blur(18px)}.fsm-title{font-size:28px;font-weight:800;margin:0;color:#fff}.fsm-sub{color:#a8a8bd;margin-top:6px}.fsm-btn{display:inline-flex;align-items:center;gap:8px;border:0;border-radius:12px;padding:10px 14px;background:linear-gradient(135deg,#7c3aed,#06b6d4);color:#fff;font-weight:700;text-decoration:none}.fsm-btn.secondary{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1)}.fsm-btn.danger{background:#dc2626}.fsm-table{width:100%;border-collapse:separate;border-spacing:0 10px}.fsm-table th{color:#a8a8bd;font-size:13px;text-align:right;font-weight:700}.fsm-table td{background:rgba(255,255,255,.04);padding:12px;color:#fff;border-top:1px solid rgba(255,255,255,.06);border-bottom:1px solid rgba(255,255,255,.06)}.fsm-table tr td:first-child{border-radius:0 12px 12px 0}.fsm-table tr td:last-child{border-radius:12px 0 0 12px}.fsm-badge{display:inline-flex;border-radius:999px;padding:5px 10px;font-size:12px;background:rgba(124,58,237,.2);color:#ddd}.fsm-input,.fsm-select,.fsm-textarea{width:100%;border-radius:12px;border:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.06);color:#fff;padding:11px 13px;outline:none}.fsm-textarea{min-height:120px}.fsm-label{display:block;color:#ddd;font-weight:700;margin-bottom:8px}.fsm-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}.fsm-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.fsm-stat{font-size:30px;color:#fff;font-weight:900}.fsm-muted{color:#a8a8bd}.fsm-alert{padding:12px 14px;border-radius:14px;background:rgba(34,197,94,.13);color:#bbf7d0;border:1px solid rgba(34,197,94,.25);margin:14px 0}@media(max-width:900px){.fsm-grid-4,.fsm-grid-3,.fsm-row{grid-template-columns:1fr}.fsm-wrap{padding:14px}}
</style>
<div class="fsm-wrap">

@php($title='التحليلات')

<div class="fsm-card" style="margin-bottom:16px;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
 <div>
  <h1 class="fsm-title">{{ $title ?? 'Fanzly Social Manager' }}</h1>
  <div class="fsm-sub">إدارة حسابات السوشيال، النشر، الجدولة، التحليلات، والذكاء الصناعي.</div>
 </div>
 <div class="fsm-actions">
  <a class="fsm-btn secondary" href="{{ route('social-manager.admin.dashboard') }}">الرئيسية</a>
  <a class="fsm-btn secondary" href="{{ route('social-manager.admin.providers.index') }}">المنصات</a>
  <a class="fsm-btn secondary" href="{{ route('social-manager.admin.accounts.index') }}">الحسابات</a>
  <a class="fsm-btn secondary" href="{{ route('social-manager.admin.posts.index') }}">المنشورات</a>
  <a class="fsm-btn secondary" href="{{ route('social-manager.admin.analytics.index') }}">التحليلات</a>
 </div>
</div>
@if(session('status'))<div class="fsm-alert">{{ session('status') }}</div>@endif

<div class="fsm-grid fsm-grid-4"><div class="fsm-card"><div class="fsm-muted">Views</div><div class="fsm-stat">{{ number_format($totals->views ?? 0) }}</div></div><div class="fsm-card"><div class="fsm-muted">Likes</div><div class="fsm-stat">{{ number_format($totals->likes ?? 0) }}</div></div><div class="fsm-card"><div class="fsm-muted">Comments</div><div class="fsm-stat">{{ number_format($totals->comments ?? 0) }}</div></div><div class="fsm-card"><div class="fsm-muted">Shares</div><div class="fsm-stat">{{ number_format($totals->shares ?? 0) }}</div></div></div>
<div class="fsm-grid fsm-grid-3" style="margin-top:16px"><div class="fsm-card"><h3 style="color:#fff;margin-top:0">حسب المنصة</h3>@foreach($byProvider as $row)<div style="display:flex;justify-content:space-between;color:#fff;margin:10px 0"><span>{{ $row->provider_key }}</span><strong>{{ $row->posts }}</strong></div>@endforeach</div><div class="fsm-card" style="grid-column:span 2"><h3 style="color:#fff;margin-top:0">آخر النتائج</h3><table class="fsm-table"><thead><tr><th>المنشور</th><th>المنصة</th><th>Views</th><th>Likes</th></tr></thead><tbody>@forelse($latest as $post)<tr><td>{{ $post->title ?: Str::limit($post->caption, 50) }}</td><td>{{ $post->provider_key }}</td><td>{{ optional($post->latestMetric)->views ?? 0 }}</td><td>{{ optional($post->latestMetric)->likes ?? 0 }}</td></tr>@empty<tr><td colspan="4">لا توجد تحليلات بعد.</td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
