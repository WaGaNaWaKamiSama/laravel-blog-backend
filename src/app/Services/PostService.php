<?php

namespace App\Services;

use App\Models\Post;
use App\Enums\PostStatus;
use Illuminate\Support\Str;
use Exception;

class PostService
{
    public function getAllPosts($filters = [])
    {
        $query = Post::where('status', 'published');

        if (isset($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (isset($filters['author'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['author']}%");
            });
        }

        if (isset($filters['search'])) {
            $query->where('title', 'like', "%{$filters['search']}%");
        }

        if (isset($filters['date'])) {
            $query->whereDate('created_at', $filters['date']);
        }

        return $query->with(['user', 'category'])->latest()->get();
    }

    public function getPostBySlug($slug)
    {
        return Post::where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'user',
                'category',
                'comments' => function ($query) {
                    $query->where('is_approved', true);
                }
            ])
            ->firstOrFail();
    }

    public function createPost(array $data, $userId)
    {
        $post = Post::create([
            'user_id' => $userId,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . uniqid(),
            'content' => $data['content'],
            'image' => $data['image'] ?? null,
            'status' => PostStatus::PENDING_REVIEW,
        ]);

        return $post->load(['user', 'category']);
    }

    public function updatePost($id, array $data, $userId)
    {
        $post = Post::where('id', $id)->where('user_id', $userId)->firstOrFail();

        $post->update([
            'title' => $data['title'] ?? $post->title,
            'content' => $data['content'] ?? $post->content,
            'category_id' => $data['category_id'] ?? $post->category_id,
            'image' => $data['image'] ?? $post->image,
            'status' => $data['status'] ?? \App\Enums\PostStatus::PENDING_REVIEW,
        ]);

        return $post->load(['user', 'category']);
    }
}