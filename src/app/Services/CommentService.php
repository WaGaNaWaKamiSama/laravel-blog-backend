<?php

namespace App\Services;

use App\Models\Comment;
use Exception;

class CommentService
{
    public function getCommentsByPost($postId)
    {
        return Comment::where('post_id', $postId)
            ->where('is_approved', true)
            ->with('user:id,name')
            ->latest()
            ->get();
    }

    public function createComment(array $data, $userId)
    {
        $comment = Comment::create([
            'post_id' => $data['post_id'],
            'user_id' => $userId,
            'content' => $data['content'],
            'is_approved' => false,
        ]);

        return $comment->load('user:id,name');
    }
}