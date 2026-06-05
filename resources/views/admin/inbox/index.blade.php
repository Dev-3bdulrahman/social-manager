@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'Social Inbox'])
<div class="fsm-card"><table class="fsm-table"><thead><tr><th>المنصة</th><th>المرسل</th><th>الرسالة</th><th>الحالة</th><th></th></tr></thead><tbody>@forelse($messages as $message)<tr><td>{{ $message->provider_key }}</td><td>{{ $message->from_name ?: $message->from_handle ?: '-' }}</td><td>{{ $message->body ?: '-' }}</td><td><span class="fsm-badge">{{ $message->status }}</span></td><td>@if($message->status !== 'resolved')<form method="POST" action="{{ route('social-manager.admin.inbox.resolve',$message) }}">@csrf<button class="fsm-btn secondary">إغلاق</button></form>@endif</td></tr>@empty<tr><td colspan="5">لا توجد رسائل.</td></tr>@endforelse</tbody></table>{{ $messages->links() }}</div>
@include('social-manager::admin.partials.footer')
@endsection
