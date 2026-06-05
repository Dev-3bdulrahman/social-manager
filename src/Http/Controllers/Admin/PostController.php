<?php

namespace Fanzly\SocialManager\Http\Controllers\Admin;

use Fanzly\SocialManager\Jobs\PublishScheduledPostJob;
use Fanzly\SocialManager\Models\SocialAccount;
use Fanzly\SocialManager\Models\SocialPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = SocialPost::query()->with(['account','latestMetric'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->latest()->paginate(20);
        return view('social-manager::admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $accounts = SocialAccount::query()->where('status', 'connected')->orderBy('provider_key')->get();
        return view('social-manager::admin.posts.create', compact('accounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'social_account_id' => ['required','exists:social_accounts,id'],
            'post_type' => ['required','string','max:40'],
            'title' => ['nullable','string','max:255'],
            'caption' => ['nullable','string'],
            'media' => ['nullable','string'],
            'hashtags' => ['nullable','string'],
            'scheduled_at' => ['nullable','date'],
            'status' => ['required','in:draft,approved,scheduled'],
        ]);
        $account = SocialAccount::query()->findOrFail($validated['social_account_id']);
        $post = SocialPost::query()->create([
            'user_id' => $request->user()->getAuthIdentifier(),
            'social_account_id' => $account->id,
            'provider_key' => $account->provider_key,
            'post_type' => $validated['post_type'],
            'title' => $validated['title'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'media' => $this->lines($validated['media'] ?? ''),
            'hashtags' => $this->tags($validated['hashtags'] ?? ''),
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'status' => $validated['status'],
            'metadata' => [],
        ]);
        return redirect()->route('social-manager.admin.posts.index')->with('status', 'Post saved #' . $post->id);
    }

    public function edit(SocialPost $post)
    {
        $accounts = SocialAccount::query()->where('status', 'connected')->orderBy('provider_key')->get();
        return view('social-manager::admin.posts.edit', compact('post', 'accounts'));
    }

    public function update(SocialPost $post, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'social_account_id' => ['required','exists:social_accounts,id'],
            'post_type' => ['required','string','max:40'],
            'title' => ['nullable','string','max:255'],
            'caption' => ['nullable','string'],
            'media' => ['nullable','string'],
            'hashtags' => ['nullable','string'],
            'scheduled_at' => ['nullable','date'],
            'status' => ['required','in:draft,approved,scheduled,cancelled'],
        ]);
        $account = SocialAccount::query()->findOrFail($validated['social_account_id']);
        $post->update([
            'social_account_id' => $account->id,
            'provider_key' => $account->provider_key,
            'post_type' => $validated['post_type'],
            'title' => $validated['title'] ?? null,
            'caption' => $validated['caption'] ?? null,
            'media' => $this->lines($validated['media'] ?? ''),
            'hashtags' => $this->tags($validated['hashtags'] ?? ''),
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'status' => $validated['status'],
        ]);
        return redirect()->route('social-manager.admin.posts.index')->with('status', 'Post updated.');
    }

    public function publishNow(SocialPost $post): RedirectResponse
    {
        PublishScheduledPostJob::dispatch($post->id)->onQueue(config('social-manager.queue'));
        $post->update(['status' => 'scheduled', 'scheduled_at' => now()]);
        return back()->with('status', 'Publish job dispatched.');
    }

    public function destroy(SocialPost $post): RedirectResponse
    {
        $post->delete();
        return back()->with('status', 'Post deleted.');
    }

    private function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R+/', $value))));
    }

    private function tags(string $value): array
    {
        return array_values(array_filter(array_map(fn ($v) => ltrim(trim($v), '#'), preg_split('/[,\s]+/', $value))));
    }
}
