@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'AI Providers'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<div class="rounded-2xl border bg-white p-6 shadow-sm">
<table class="w-full text-sm"><thead><tr class="text-left text-gray-500"><th>Name</th><th>Key</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($providers as $provider)<tr class="border-t"><td class="py-3 font-medium">{{ $provider->name }}</td><td>{{ $provider->key }}</td><td>{{ $provider->is_enabled ? 'Enabled' : 'Disabled' }}</td><td><a class="text-indigo-600" href="{{ route('social-manager.admin.ai-providers.edit',$provider->key) }}">Settings</a></td></tr>@endforeach
</tbody></table></div>
</div>
@endsection
