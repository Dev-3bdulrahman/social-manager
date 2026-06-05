@extends('layouts.app')
@section('content')
@include('social-manager::admin.partials.header', ['title' => 'Prompt Form'])
<div class="space-y-6">
@if(session('success'))<div class="rounded-xl bg-green-50 p-4 text-green-700">{{ session('success') }}</div>@endif
@if(session('plain_text_token'))<div class="rounded-xl bg-yellow-50 p-4 text-yellow-800"><b>API Token:</b> <code>{{ session('plain_text_token') }}</code><br>انسخه الآن لأنه لن يظهر مرة أخرى.</div>@endif

<form method="POST" action="{{ $prompt->exists ? route('social-manager.admin.prompts.update',$prompt) : route('social-manager.admin.prompts.store') }}" class="rounded-2xl border bg-white p-6 shadow-sm space-y-4">@csrf @if($prompt->exists) @method('PUT') @endif
<div class="grid md:grid-cols-3 gap-4"><input class="rounded-xl border-gray-300" name="key" value="{{ old('key',$prompt->key) }}" placeholder="key"><input class="rounded-xl border-gray-300" name="name" value="{{ old('name',$prompt->name) }}" placeholder="Name"><input class="rounded-xl border-gray-300" name="type" value="{{ old('type',$prompt->type ?: 'caption') }}" placeholder="type"></div>
<textarea class="w-full rounded-xl border-gray-300" rows="4" name="system_prompt" placeholder="System prompt">{{ old('system_prompt',$prompt->system_prompt) }}</textarea>
<textarea class="w-full rounded-xl border-gray-300" rows="10" name="user_prompt_template" placeholder="Use variables like {{niche}}, {{platform}}, {{brand_voice}}, {{knowledge_base}}">{{ old('user_prompt_template',$prompt->user_prompt_template) }}</textarea>
<div class="grid md:grid-cols-2 gap-4"><input class="rounded-xl border-gray-300" name="default_ai_provider" value="{{ old('default_ai_provider',$prompt->default_ai_provider) }}" placeholder="openai"><input class="rounded-xl border-gray-300" name="default_model" value="{{ old('default_model',$prompt->default_model) }}" placeholder="model"></div>
<label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$prompt->is_active ?? true))> Active</label><button class="rounded-xl bg-indigo-600 px-4 py-2 text-white">Save</button></form>
</div>
@endsection
