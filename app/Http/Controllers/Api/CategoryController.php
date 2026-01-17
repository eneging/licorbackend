<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;

class CategoryController extends Controller
{
    // 🟢 Listar categorías
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Categorías cargadas correctamente',
            'data' => CategoryResource::collection($categories),
            'errors' => null,
        ]);
    }

    // 🟢 Productos por categoría (slug)
    public function products(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada',
                'data' => null,
                'errors' => null,
            ], 404);
        }

        $products = $category->products()
            ->where('is_active', true)
            ->with('category')
            ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'Productos cargados correctamente',
            'data' => [
                'category' => new CategoryResource($category),
                'products' => ProductResource::collection($products),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ],
            ],
            'errors' => null,
        ]);
    }
}