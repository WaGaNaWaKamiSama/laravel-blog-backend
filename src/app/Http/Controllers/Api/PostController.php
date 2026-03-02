<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ApiResponseTrait;
use App\Http\StorePostRequest;
use App\Http\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class PostController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        try {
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
                ->get();

            return $this->successResponse($posts, 'Yazılar listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yazılar yüklenirken hata oluştu', 500);
        }
    }

    public function show($slug)
    {
        try {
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

            return $this->successResponse($post, 'Yazı detayı');
        } catch (Exception $e) {
            return $this->errorResponse('Yazı bulunamadı', 404);
        }
    }

    public function store(StorePostRequest $request)
    {
        try {
            $post = Post::create([
                'user_id' => $request->user()->id,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => Str::slug($request->title) . '-' . uniqid(),
                'content' => $request->content,
                'image' => $request->image,
                'status' => 'draft',
            ]);

            $post->load(['user', 'category']);

            return $this->successResponse($post, 'Yazınız başarıyla oluşturuldu ve admin onayı bekliyor', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Yazı oluşturulurken hata oluştu', 500);
        }
    }

    public function update(UpdatePostRequest $request, $id)
    {
        try {
            $post = Post::where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

            $post->update([
                'title' => $request->title ?? $post->title,
                'content' => $request->content ?? $post->content,
                'category_id' => $request->category_id ?? $post->category_id,
                'image' => $request->image ?? $post->image,
                'status' => $request->status ?? 'draft',
            ]);

            $post->load(['user', 'category']);

            return $this->successResponse($post, 'Yazı başarıyla güncellendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yazı güncellenirken hata oluştu', 500);
        }
    }
}
