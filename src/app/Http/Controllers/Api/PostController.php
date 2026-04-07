<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Requests\StorePostRequest;
use App\Requests\UpdatePostRequest;
use App\Services\PostService;
use App\Traits\ApiResponseTrait;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

class PostController extends Controller
{
    use ApiResponseTrait;

    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index(Request $request)
    {
        // View permission kontrolü
        $user = auth('sanctum')->user();
        if ($user && !$user->can('frontend view posts')) {
            return $this->errorResponse('Gönderileri görüntüleme yetkiniz kısıtlanmıştır.', 403);
        }

        try {
            $posts = $this->postService->getAllPosts($request->all());
            return $this->successResponse($posts, 'Yazılar listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yazılar yüklenirken hata oluştu', 500);
        }
    }

    public function show($slug)
    {
        // View permission kontrolü
        $user = auth('sanctum')->user();
        if ($user && !$user->can('frontend view posts')) {
            return $this->errorResponse('Gönderi görüntüleme yetkiniz kısıtlanmıştır.', 403);
        }

        try {
            $post = $this->postService->getPostBySlug($slug);
            return $this->successResponse($post, 'Yazı detayı');
        } catch (Exception $e) {
            return $this->errorResponse('Yazı bulunamadı', 404);
        }
    }

    public function store(StorePostRequest $request)
    {
        try {
            $post = $this->postService->createPost($request->validated(), $request->user()->id);
            return $this->successResponse($post, 'Yazınız başarıyla oluşturuldu ve admin onayı bekliyor', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Yazı oluşturulurken hata oluştu', 500);
        }
    }

    public function update(UpdatePostRequest $request, $id)
    {
        // Permission kontrolü
        if (!$request->user()->can('frontend edit posts')) {
            return $this->errorResponse('Bu işlem için yetkiniz yok', 403);
        }
        
        try {
            $post = $this->postService->updatePost($id, $request->validated(), $request->user()->id);
            return $this->successResponse($post, 'Yazı başarıyla güncellendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yazı güncellenirken hata oluştu', 500);
        }
    }
}