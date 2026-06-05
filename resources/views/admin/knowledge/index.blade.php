@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Knowledge Base'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" class="rounded-2xl border bg-white p-6 shadow-sm space-y-4">@csrf
<div class="grid md:grid-cols-3 gap-4"><input class="rounded-xl border-gray-300" name="title" placeholder="Company services"><input class="rounded-xl border-gray-300" name="type" value="text"><input class="rounded-xl border-gray-300" name="source_url" placeholder="https://..."></div>
<textarea class="w-full rounded-xl border-gray-300" rows="8" name="content" placeholder="Paste brand guide, products, services, FAQs..."></textarea><label><input type="checkbox" name="is_active" value="1" checked> Active</label><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Save</button></form>
<div class="rounded-2xl border bg-white p-6 shadow-sm"><table class="w-full text-sm"><tbody>@foreach($documents as $doc)<tr class="border-t"><td class="py-3 font-medium">{{ $doc->title }}</td><td>{{ $doc->type }}</td><td>{{ $doc->is_active ? 'Active':'' }}</td></tr>@endforeach</tbody></table>{{ $documents->links() }}</div>
</div>
@endsection
