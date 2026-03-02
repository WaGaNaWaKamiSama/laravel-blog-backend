<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ApiResponseTrait;
use App\Http\StoreCommentRequest;
use App\Models\Comment;
use Exception;

class CommentController extends Controller
{
    use ApiResponseTrait;

    public function index($post_id)
    {
        try {
            $comments = Comment::where('post_id', $post_id)
                ->where('is_approved', true)
                ->with('user:id,name')
                ->latest()
                ->get();

            return $this->successResponse($comments, 'Yorumlar listelendi');
        } catch (Exception $e) {
            return $this->errorResponse('Yorumlar yüklenirken hata oluştu', 500);
        }
    }

    public function store(StoreCommentRequest $request, $post_id)
    {
        \Log::info('Comment store attempt:', [
            'post_id' => $post_id,
            'content' => $request->content,
            'user_id' => $request->user()->id ?? 'no user'
        ]);
        
        try {
            $comment = Comment::create([
                'post_id' => $post_id,
                'user_id' => $request->user()->id,
                'content' => $request->content,
                'is_approved' => false,
            ]);

            $comment->load('user:id,name');

            \Log::info('Comment created successfully:', ['comment_id' => $comment->id]);

            return $this->successResponse($comment, 'Yorumunuz başarıyla eklendi ve admin onayı bekliyor', 201);
        } catch (Exception $e) {
            \Log::error('Comment creation failed:', ['error' => $e->getMessage()]);
            return $this->errorResponse('Yorum eklenirken hata oluştu', 500);
        }
    }
}
