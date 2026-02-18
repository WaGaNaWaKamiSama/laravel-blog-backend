<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::where('status', 'published')
            ->when($request->category, function ($query, $category) {
                return $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            ->when($request->author, function ($query, $author) {
                return $query->whereHas('user', function ($q) use ($author) {
                    $q->where('name', 'like', "%{$author}%");
                });
            })
            ->when($request->search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->date, function ($query, $date) {
                return $query->whereDate('created_at', $date);
            })
            ->with(['user', 'category'])
            ->latest()
            ->paginate(10);

        return response()->json($posts);
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'user',
                'category',
                'comments' => function ($query) {
                    $query->where('is_approved', true);
                }
            ])
            ->firstOrFail();

        return response()->json($post);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string', // Or file upload if handled
        ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . uniqid(),
            'content' => $request->content,
            'image' => $request->image,
            'status' => 'pending', // Default
        ]);

        return response()->json($post, 201);
    }

    public function update(Request $request, $id)
    {
        $post = Post::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'category_id' => 'sometimes|exists:categories,id',
            'image' => 'nullable|string',
        ]);

        $post->update([
            'title' => $request->title ?? $post->title,
            'content' => $request->content ?? $post->content,
            'category_id' => $request->category_id ?? $post->category_id,
            'image' => $request->image ?? $post->image,
            'status' => 'pending', // Re-approval needed on update? Usually yes.
        ]);

        return response()->json($post);
    }
}
