@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Trend Engine'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm grid md:grid-cols-5 gap-4">@csrf
<input class="rounded-xl border-gray-300" name="country" placeholder="Egypt"><input class="rounded-xl border-gray-300" name="niche" placeholder="Cosmetics"><input class="rounded-xl border-gray-300" name="provider_key" placeholder="instagram"><input class="rounded-xl border-gray-300" name="keywords" placeholder="keyword1, keyword2"><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Generate</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><tbody>@foreach($reports as $r)<tr class="border-t"><td class="py-3 font-medium">{{ $r->niche }}</td><td>{{ $r->country }}</td><td>{{ implode(', ', $r->keywords ?? []) }}</td><td>{{ optional($r->generated_at)->diffForHumans() }}</td></tr>@endforeach</tbody></table>{{ $reports->links() }}</div>
</div>
@endsection
