@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Brand Voice'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm space-y-4">@csrf
<div class="grid md:grid-cols-4 gap-4"><input class="rounded-xl border-gray-300" name="name" placeholder="Luxury Arabic"><input class="rounded-xl border-gray-300" name="tone" placeholder="Professional"><input class="rounded-xl border-gray-300" name="language" value="ar"><label><input type="checkbox" name="is_default" value="1"> Default</label></div>
<textarea class="w-full rounded-xl border-gray-300" name="description" rows="4" placeholder="Describe brand tone, style, forbidden words..."></textarea><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Save</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><tbody>@foreach($voices as $voice)<tr class="border-t"><td class="py-3 font-medium">{{ $voice->name }}</td><td>{{ $voice->tone }}</td><td>{{ $voice->language }}</td><td>{{ $voice->is_default ? 'Default':'' }}</td></tr>@endforeach</tbody></table>{{ $voices->links() }}</div>
</div>
@endsection
