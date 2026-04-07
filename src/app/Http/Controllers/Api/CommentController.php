<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Requests\StoreCommentRequest;
use App\Services\CommentService;
use App\Traits\ApiResponseTrait;
use App\Models\Comment;
use Exception;

class CommentController extends Controller
{
    use ApiResponseTrait;

    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index($post_id)
    {
        // View comments permission kontrolü
        $user = auth('sanctum')->user();
        if ($user && !$user->can('frontend view comments')) {
            return $this->errorResponse('Yorumları görüntüleme yetkiniz kısıtlanmıştır.', 403);
        }

        try {
            $comments = $this->commentService->getCommentsByPost($post_id);
            return $this->successResponse($comments, 'Yorumlar listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yorumlar yüklenirken hata oluştu', 500);
        }
    }

    public function store(StoreCommentRequest $request, $post_id)
    {
        try {
            $data = array_merge($request->validated(), ['post_id' => $post_id]);
            $comment = $this->commentService->createComment($data, $request->user()->id);
            return $this->successResponse($comment, 'Yorumunuz başarıyla eklendi ve admin onayı bekliyor', 201);
        } catch (Exception $e) {
            return $this->errorResponse('Yorum eklenirken hata oluştu', 500);
        }
    }
}