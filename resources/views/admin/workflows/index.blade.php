@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Workflow Builder'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm grid md:grid-cols-4 gap-4">@csrf
<input class="rounded-xl border-gray-300" name="name" placeholder="Notify after publish"><input class="rounded-xl border-gray-300" name="trigger_event" placeholder="post.published"><input class="rounded-xl border-gray-300" name="webhook_url" placeholder="n8n webhook url"><label><input type="checkbox" name="is_enabled" checked> Enabled</label><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Save</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><tbody>@foreach($workflows as $w)<tr class="border-t"><td class="py-3 font-medium">{{ $w->name }}</td><td>{{ $w->trigger_event }}</td><td>{{ $w->is_enabled ? 'Enabled':'Disabled' }}</td></tr>@endforeach</tbody></table>{{ $workflows->links() }}</div>
</div>
@endsection
