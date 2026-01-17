<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /* =====================================================
       🟢 1. LISTADO GENERAL (Paginación Dinámica)
       - Soporta ?per_page=1000 (SOLUCIÓN A TU PROBLEMA)
    ===================================================== */
    public function index(Request $request)
    {
        $cacheKey = 'products:index:v4:' . md5(json_encode($request->all()));

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($request) {
            
            $query = Product::with('category')->where('is_active', true);

            // Filtros
            if ($request->boolean('offer')) {
                $query->where('is_offer', true)
                      ->whereNotNull('offer_price')
                      ->where('offer_price', '>', 0);
            }

            if ($request->filled('category')) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            // ⚙️ PAGINACIÓN DINÁMICA
            // Si el front pide per_page, lo usamos. Si no, usamos 12.
            $perPage = $request->input('per_page', $request->input('limit', 12));

            // Si pide "todo" o "sin paginación", damos 1000
            if ($request->input('pagination') === 'false' || $request->boolean('all')) {
                $perPage = 1000;
            }

            // Seguridad: Máximo 2000
            $perPage = (int) $perPage;
            if ($perPage <= 0) $perPage = 12;
            if ($perPage > 2000) $perPage = 2000;

            $products = $query->orderBy('name')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data'    => ProductResource::collection($products),
                'meta'    => [
                    'current_page' => $products->currentPage(),
                    'last_page'    => $products->lastPage(),
                    'total'        => $products->total(),
                    'per_page'     => $products->perPage(),
                ],
            ]);
        });
    }

    /* =====================================================
       🟢 2. COMBOS (NUEVO - Lógica en Backend)
       - Filtra Categoría 11 O nombre con "+"
    ===================================================== */
    public function combos()
    {
        return Cache::remember('products:combos_list:v1', now()->addMinutes(10), function () {
            
            $COMBO_CATEGORY_ID = 11;

            $products = Product::with('category')
                ->where('is_active', true)
                ->where(function ($query) use ($COMBO_CATEGORY_ID) {
                    $query->where('category_id', $COMBO_CATEGORY_ID)
                          ->orWhere('name', 'LIKE', '%+%')
                          ->orWhere('name', 'LIKE', '%combo%');
                })
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'count'   => $products->count(),
                'data'    => ProductResource::collection($products),
            ]);
        });
    }

    /* =====================================================
       🟢 3. POR CATEGORÍA (NUEVO - Optimizado)
    ===================================================== */
    public function byCategory($slug)
    {
        $cacheKey = "products:category_view:{$slug}";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($slug) {
            $products = Product::with('category')
                ->where('is_active', true)
                ->whereHas('category', function ($query) use ($slug) {
                    $query->where('slug', $slug);
                })
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'category_slug' => $slug,
                'count'   => $products->count(),
                'data'    => ProductResource::collection($products),
            ]);
        });
    }

    /* =====================================================
       🟢 4. VER PRODUCTO POR SLUG
    ===================================================== */
    public function show(string $slug)
    {
        return Cache::remember("product:show:{$slug}", now()->addMinutes(10), function () use ($slug) {
            $product = Product::with('category')
                ->where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if (! $product) {
                return response()->json(['success' => false, 'message' => 'Producto no encontrado'], 404);
            }

            return response()->json(['success' => true, 'data' => new ProductResource($product)]);
        });
    }

    /* =====================================================
       🟢 5. BÚSQUEDA AVANZADA (Restaurado)
    ===================================================== */
    public function search(Request $request)
    {
        $request->validate(['q' => 'required|string|min:1']);
        $queryTerm = strtolower(trim($request->q));
        $terms = explode(' ', $queryTerm);

        // Agregué soporte para per_page aquí también
        $perPage = (int) $request->input('per_page', 12);
        if ($perPage > 100) $perPage = 100;

        $products = Product::with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"]);
                }
            })
            ->orderByRaw("
                CASE
                    WHEN LOWER(name) LIKE ? THEN 1
                    WHEN LOWER(name) LIKE ? THEN 2
                    ELSE 3
                END
            ", ["{$queryTerm}%", "% {$queryTerm}%"])
            ->orderBy('name')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'query'   => $queryTerm,
            'data'    => ProductResource::collection($products->items())->resolve(),
            'meta'    => [
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
                'total'        => $products->total(),
            ],
        ]);
    }

    /* =====================================================
       🟢 6. AUTOCOMPLETE (Restaurado)
    ===================================================== */
    public function autocomplete(Request $request)
    {
        $request->validate(['q' => 'required|string|min:2']);
        $term = strtolower($request->q);
        $cacheKey = "autocomplete:{$term}";

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($term) {
            $products = Product::with('category')
                ->select('id', 'name', 'slug', 'price', 'offer_price', 'is_offer', 'stock', 'image_url', 'category_id')
                ->where('is_active', true)
                ->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"]) // Búsqueda más flexible
                ->limit(6)
                ->get();

            return response()->json(['success' => true, 'data' => ProductResource::collection($products)->resolve()]);
        });
    }

    /* =====================================================
       🟢 7. TODOS LOS PRODUCTOS (Restaurado para tu ruta /all)
    ===================================================== */
    public function all()
    {
        return Cache::remember('products:all_list:v2', now()->addMinutes(10), function () {
            $products = Product::with('category')->where('is_active', true)->get();
            return response()->json([
                'success' => true, 
                'count' => $products->count(), 
                'data' => ProductResource::collection($products)
            ]);
        });
    }

    /* =====================================================
       🟢 8. OFERTAS (Restaurado para tu ruta /offers)
    ===================================================== */
    public function offers()
    {
        return Cache::remember('products:offers:home', now()->addMinutes(10), function () {
            $products = Product::with('category')
                ->where('is_active', true)
                ->where('is_offer', true)
                ->whereNotNull('offer_price')
                ->where('offer_price', '>', 0)
                ->latest()
                ->take(12)
                ->get();

            return response()->json(['success' => true, 'data' => ProductResource::collection($products)]);
        });
    }
}