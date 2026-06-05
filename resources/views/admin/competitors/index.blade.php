@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Competitor Intelligence'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm grid md:grid-cols-4 gap-4">@csrf
<input class="rounded-xl border-gray-300" name="name" placeholder="Competitor name"><input class="rounded-xl border-gray-300" name="provider_key" placeholder="instagram"><input class="rounded-xl border-gray-300 md:col-span-2" name="profile_url" placeholder="https://..."><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Add</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><tbody>@foreach($competitors as $c)<tr class="border-t"><td class="py-3 font-medium">{{ $c->name }}</td><td>{{ $c->provider_key }}</td><td>{{ $c->profile_url }}</td><td>{{ optional($c->last_synced_at)->diffForHumans() }}</td></tr>@endforeach</tbody></table>{{ $competitors->links() }}</div>
</div>
@endsection
