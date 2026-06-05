@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'الإشعارات'])
<div class="fsm-card"><table class="fsm-table"><thead><tr><th>النوع</th><th>العنوان</th><th>الوصف</th><th>الحالة</th><th></th></tr></thead><tbody>@forelse($notifications as $notification)<tr><td>{{ $notification->type }}</td><td>{{ $notification->title }}</td><td>{{ $notification->body }}</td><td>{{ $notification->read_at ? 'مقروء' : 'جديد' }}</td><td>@unless($notification->read_at)<form method="POST" action="{{ route('social-manager.admin.notifications.read',$notification) }}">@csrf<button class="fsm-btn secondary">تعليم كمقروء</button></form>@endunless</td></tr>@empty<tr><td colspan="5">لا توجد إشعارات.</td></tr>@endforelse</tbody></table>{{ $notifications->links() }}</div>
@include('social-manager::admin.partials.footer')
@endsection
