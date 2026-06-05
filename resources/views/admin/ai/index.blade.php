@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'AI Content Planner'])
<div class="fsm-card"><form method="POST" action="{{ route('social-manager.admin.ai.generate-plan') }}">@csrf<div class="fsm-row"><div><label class="fsm-label">المجال</label><input class="fsm-input" name="niche" placeholder="مطاعم، عقارات، برمجة..." required></div><div><label class="fsm-label">المنصة</label><select class="fsm-select" name="platform"><option>instagram</option><option>facebook</option><option>youtube</option><option>tiktok</option><option>linkedin</option></select></div><div><label class="fsm-label">الدولة</label><input class="fsm-input" name="country" placeholder="Egypt / UAE"></div><div><label class="fsm-label">الهدف</label><input class="fsm-input" name="goal" placeholder="مبيعات / تفاعل / وعي"></div></div><button class="fsm-btn" style="margin-top:12px">إنشاء خطة أسبوعية</button></form></div>
@include('social-manager::admin.partials.footer')
@endsection
