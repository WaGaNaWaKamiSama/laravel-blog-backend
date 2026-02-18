<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        return response()->json(['data' => $categories]);
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'posts' => function ($query) {
                    $query->where('status', 'published')->latest();
                }
            ])
            ->firstOrFail();

        return response()->json(['data' => $category]);
    }
}
