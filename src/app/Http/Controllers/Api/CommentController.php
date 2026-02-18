<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index($post_id)
    {
        return Comment::where('post_id', $post_id)
            ->where('is_approved', true)
            ->with('user:id,name') // Only return user name and id
            ->latest()
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'content' => 'required|string',
        ]);

        $comment = Comment::create([
            'post_id' => $request->post_id,
            'user_id' => $request->user()->id,
            'content' => $request->content,
            'is_approved' => false,
        ]);

        return response()->json(['message' => 'Comment submitted for approval'], 201);
    }
}
