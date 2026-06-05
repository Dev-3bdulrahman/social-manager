@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'تقويم المحتوى'])
<div class="fsm-card"><table class="fsm-table"><thead><tr><th>التاريخ</th><th>الحساب</th><th>المحتوى</th><th>الحالة</th></tr></thead><tbody>@forelse($posts as $post)<tr><td>{{ optional($post->scheduled_at)->format('Y-m-d H:i') }}</td><td>{{ $post->account?->displayName() }}</td><td>{{ $post->title ?: Str::limit($post->caption,80) }}</td><td><span class="fsm-badge">{{ $post->status }}</span></td></tr>@empty<tr><td colspan="4">لا توجد منشورات مجدولة.</td></tr>@endforelse</tbody></table></div>
@include('social-manager::admin.partials.footer')
@endsection
