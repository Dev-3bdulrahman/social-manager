@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'اعتماد المحتوى'])
<div class="fsm-card"><table class="fsm-table"><thead><tr><th>المحتوى</th><th>المنصة</th><th>الحالة</th><th></th></tr></thead><tbody>@forelse($posts as $post)<tr><td>{{ $post->title ?: Str::limit($post->caption,90) }}</td><td>{{ $post->provider_key }}</td><td>{{ $post->status }}</td><td class="fsm-actions"><form method="POST" action="{{ route('social-manager.admin.approvals.approve',$post) }}">@csrf<button class="fsm-btn">اعتماد</button></form><form method="POST" action="{{ route('social-manager.admin.approvals.reject',$post) }}">@csrf<button class="fsm-btn danger">رفض</button></form></td></tr>@empty<tr><td colspan="4">لا توجد منشورات تحتاج مراجعة.</td></tr>@endforelse</tbody></table>{{ $posts->links() }}</div>
@include('social-manager::admin.partials.footer')
@endsection
