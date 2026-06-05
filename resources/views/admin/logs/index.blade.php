@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'Audit Logs'])
<div class="fsm-card"><table class="fsm-table"><thead><tr><th>الحدث</th><th>الوصف</th><th>الوقت</th></tr></thead><tbody>@forelse($logs as $log)<tr><td>{{ $log->event }}</td><td>{{ $log->description }}</td><td>{{ $log->created_at }}</td></tr>@empty<tr><td colspan="3">لا توجد Logs.</td></tr>@endforelse</tbody></table>{{ $logs->links() }}</div>
@include('social-manager::admin.partials.footer')
@endsection
