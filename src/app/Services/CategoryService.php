<?php

namespace App\Services;

use App\Models\Category;
use Exception;

class CategoryService
{
    public function getAllActiveCategories()
    {
        return Category::where('is_active', true)->get();
    }

    public function getCategoryBySlug($slug)
    {
        return Category::where('slug', $slug)
            ->where('is_active', true)
            ->with('posts')
            ->firstOrFail();
    }
}
