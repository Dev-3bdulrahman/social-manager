@extends(config('social-manager.layout', 'layouts.app'))
@section(config('social-manager.content_section', 'content'))
@include('social-manager::admin.partials.header', ['title' => 'نتيجة خطة AI'])
<div class="fsm-card"><pre style="white-space:pre-wrap;color:#fff;direction:ltr;text-align:left">{{ json_encode($plan, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre><a class="fsm-btn" href="{{ route('social-manager.admin.ai.index') }}">رجوع</a></div>
@include('social-manager::admin.partials.footer')
@endsection
