@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Prompt Builder'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<div class="flex justify-end"><a class="rounded-xl bg-indigo-600 px-4 py-2 text-white" href="{{ route('social-manager.admin.prompts.create') }}">New Prompt</a></div>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><thead><tr class="text-left text-gray-500"><th>Name</th><th>Key</th><th>Type</th><th></th></tr></thead><tbody>@foreach($prompts as $prompt)<tr class="border-t"><td class="py-3">{{ $prompt->name }}</td><td>{{ $prompt->key }}</td><td>{{ $prompt->type }}</td><td><a class="text-indigo-600" href="{{ route('social-manager.admin.prompts.edit',$prompt) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $prompts->links() }}</div>
</div>
@endsection
