@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'AI Usage'])
<div class="fsm-grid fsm-grid-3" style="margin-bottom:16px"><div class="fsm-card"><div class="fsm-muted">Total Credits</div><div class="fsm-stat">{{ $total }}</div></div></div><div class="fsm-card"><table class="fsm-table"><thead><tr><th>الميزة</th><th>Credits</th><th>المستخدم</th><th>الوقت</th></tr></thead><tbody>@forelse($usages as $usage)<tr><td>{{ $usage->feature }}</td><td>{{ $usage->credits }}</td><td>{{ $usage->user_id }}</td><td>{{ $usage->created_at }}</td></tr>@empty<tr><td colspan="4">لا يوجد استخدام بعد.</td></tr>@endforelse</tbody></table>{{ $usages->links() }}</div>
@include('social-manager::admin.partials.footer')
@endsection
