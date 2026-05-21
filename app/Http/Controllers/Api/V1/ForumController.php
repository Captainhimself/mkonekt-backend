<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\ForumReply;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    use FormatsApiResponses;

    public function categories()
    {
        $categories = ForumCategory::query()
            ->where('is_active', true)
            ->withCount(['posts' => fn ($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($category) => [
                'id' => (string) $category->id,
                'slug' => $category->slug,
                'name' => $category->name,
                'emoji' => $category->emoji,
                'description' => $category->description,
                'postCount' => (int) $category->posts_count,
                'post_count' => (int) $category->posts_count,
            ])
            ->values();

        return $this->ok([
            'categories' => $categories,
            'data' => $categories,
        ]);
    }

    public function posts(Request $request)
    {
        $query = ForumPost::query()
            ->with(['author', 'category'])
            ->where('status', 'active')
            ->latest();

        if ($request->filled('category_id')) {
            $query->where('forum_category_id', $request->input('category_id'));
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->input('category')));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate((int) $request->input('per_page', 20));
        $data = collect($posts->items())->map(fn ($post) => $this->postPayload($post))->values();

        return $this->ok([
            'posts' => $data,
            'data' => $data,
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'total' => $posts->total(),
            ],
        ]);
    }

    public function showPost(ForumPost $post)
    {
        $post->load(['author', 'category', 'replies.author']);

        return $this->ok([
            'post' => $this->postPayload($post, true),
            'data' => $this->postPayload($post, true),
        ]);
    }

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required_without:category', 'integer', 'exists:forum_categories,id'],
            'category' => ['required_without:category_id', 'string', 'exists:forum_categories,slug'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $categoryId = $validated['category_id'] ?? ForumCategory::where('slug', $validated['category'])->value('id');

        $post = ForumPost::create([
            'forum_category_id' => $categoryId,
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'status' => 'active',
        ])->load(['author', 'category']);

        return $this->ok([
            'message' => 'Chapisho limeongezwa.',
            'post' => $this->postPayload($post),
            'data' => $this->postPayload($post),
        ], 201);
    }

    public function storeReply(Request $request, ForumPost $post)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $reply = ForumReply::create([
            'forum_post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'status' => 'active',
        ])->load(['author']);

        $post->increment('replies_count');

        return $this->ok([
            'message' => 'Jibu limeongezwa.',
            'reply' => $this->replyPayload($reply),
            'data' => $this->replyPayload($reply),
        ], 201);
    }

    public function likePost(ForumPost $post)
    {
        $post->increment('likes_count');

        return $this->ok([
            'message' => 'Umeweka like.',
            'likes' => $post->fresh()->likes_count,
        ]);
    }

    private function postPayload(ForumPost $post, bool $includeReplies = false): array
    {
        $payload = [
            'id' => (string) $post->id,
            'categoryId' => (string) $post->forum_category_id,
            'category_id' => (string) $post->forum_category_id,
            'category' => $post->category?->name,
            'category_slug' => $post->category?->slug,
            'authorName' => $post->author?->name ?? 'Mwanachama',
            'author_name' => $post->author?->name ?? 'Mwanachama',
            'authorRole' => trim(($post->author?->role ?? 'member').' · '.($post->author?->location ?? 'Tanzania'), ' ·'),
            'author_role' => trim(($post->author?->role ?? 'member').' · '.($post->author?->location ?? 'Tanzania'), ' ·'),
            'title' => $post->title,
            'body' => $post->body,
            'timeAgo' => $post->created_at?->diffForHumans(),
            'time_ago' => $post->created_at?->diffForHumans(),
            'likes' => (int) $post->likes_count,
            'replies' => (int) $post->replies_count,
            'created_at' => optional($post->created_at)->toIso8601String(),
        ];

        if ($includeReplies) {
            $payload['reply_items'] = $post->replies->map(fn ($reply) => $this->replyPayload($reply))->values();
        }

        return $payload;
    }

    private function replyPayload(ForumReply $reply): array
    {
        return [
            'id' => (string) $reply->id,
            'body' => $reply->body,
            'authorName' => $reply->author?->name ?? 'Mwanachama',
            'author_name' => $reply->author?->name ?? 'Mwanachama',
            'created_at' => optional($reply->created_at)->toIso8601String(),
        ];
    }
}
