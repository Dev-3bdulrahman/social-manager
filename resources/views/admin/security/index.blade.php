@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Security & API Keys'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm flex gap-4">@csrf<input class="rounded-xl border-gray-300" name="name" placeholder="Production API Key"><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Create API Key</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><h3 class="font-semibold mb-3">API Keys</h3><table class="w-full text-sm"><tbody>@foreach($keys as $key)<tr class="border-t"><td class="py-3">{{ $key->name }}</td><td>{{ $key->prefix }}...</td><td>{{ optional($key->last_used_at)->diffForHumans() }}</td></tr>@endforeach</tbody></table>{{ $keys->links() }}</div>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><h3 class="font-semibold mb-3">Security Events</h3><table class="w-full text-sm"><tbody>@foreach($events as $e)<tr class="border-t"><td class="py-2">{{ $e->event }}</td><td>{{ $e->ip }}</td><td>{{ $e->created_at->diffForHumans() }}</td></tr>@endforeach</tbody></table></div>
</div>
@endsection
