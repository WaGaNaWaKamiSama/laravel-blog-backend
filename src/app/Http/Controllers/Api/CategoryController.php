<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ApiResponseTrait;
use App\Models\Category;
use Exception;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        try {
            $categories = Category::where('is_active', true)->get();
            return $this->successResponse($categories, 'Kategoriler listelendi')
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        } catch (Exception $e) {
            return $this->errorResponse('Kategoriler yüklenirken hata oluştu', 500);
        }
    }

    public function show($slug)
    {
        try {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->with('posts')
                ->firstOrFail();
            
            return $this->successResponse($category, 'Kategori detayı');
        } catch (Exception $e) {
            return $this->errorResponse('Kategori bulunamadı', 404);
        }
    }
}
