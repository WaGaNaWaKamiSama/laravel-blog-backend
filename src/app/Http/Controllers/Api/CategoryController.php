<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Services\CategoryService;
use Exception;

class CategoryController extends Controller
{
    use ApiResponseTrait;

    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        try {
            $categories = $this->categoryService->getAllActiveCategories();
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
            $category = $this->categoryService->getCategoryBySlug($slug);
            return $this->successResponse($category, 'Kategori detayı');
        } catch (Exception $e) {
            return $this->errorResponse('Kategori bulunamadı', 404);
        }
    }
}
