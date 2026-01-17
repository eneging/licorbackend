<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


use App\Http\Controllers\CommissionReportController;
use App\Http\Controllers\CulqiPaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Webhooks\CulqiWebhookController;

Route::prefix('reports/commissions')->group(function () {
    Route::get('/daily', [CommissionReportController::class, 'daily']);
    Route::get('/weekly', [CommissionReportController::class, 'weekly']);
    Route::get('/monthly', [CommissionReportController::class, 'monthly']);
    Route::get('/products', [CommissionReportController::class, 'byProduct']);
});



use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use App\Http\Controllers\Api\PaymentController;

// 🔓 AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔐 AUTENTICADO
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
  Route::post('/orders', [ApiOrderController::class, 'store']);

    Route::post('/payments/culqi', [PaymentController::class, 'payWithCulqi']);
});

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CulqiWebhookController as ApiCulqiWebhookController;

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReclamacionController;

Route::get('/categories', [CategoryController::class, 'index']);
// ✅ ESTA ES LA QUE NECESITAS
Route::get(
    '/categories/{slug}/products',
    [CategoryController::class, 'products']
);

Route::prefix('products')->group(function () {

    // 1️⃣ RUTAS ESTÁTICAS (Tus rutas anteriores + las nuevas)
    // Deben ir primero para que Laravel no piense que "offers" es el nombre de un producto.

    // http://localhost:8000/api/products/all
    Route::get('/all', [ProductController::class, 'all']); 

    // http://localhost:8000/api/products/autocomplete?q=ron
    Route::get('/autocomplete', [ProductController::class, 'autocomplete']);

    // http://localhost:8000/api/products/search?q=ron
    Route::get('/search', [ProductController::class, 'search']);

    // http://localhost:8000/api/products/offers
    Route::get('/offers', [ProductController::class, 'offers']);

    // 👉 NUEVA: http://localhost:8000/api/products/combos
    Route::get('/combos', [ProductController::class, 'combos']);


    // 2️⃣ RUTAS DINÁMICAS ESPECÍFICAS
    // También van antes del {slug} general.

    // 👉 NUEVA: http://localhost:8000/api/products/category/rones
    Route::get('/category/{slug}', [ProductController::class, 'byCategory']);


    // 3️⃣ RUTA ÍNDICE (Listado general paginado)
    
    // http://localhost:8000/api/products
    Route::get('/', [ProductController::class, 'index']);


    // 4️⃣ RUTA COMODÍN (SIEMPRE AL FINAL)
    // Esta ruta atrapa "cualquier cosa" que pongas después de /products/.
    // Si pones /products/offers y esta ruta estuviera arriba, Laravel buscaría un producto llamado "offers".
    
    // http://localhost:8000/api/products/ron-cartavio
    Route::get('/{slug}', [ProductController::class, 'show']);

});



Route::post('/libro-reclamaciones', [ReclamacionController::class, 'store']);

Route::post('/webhooks/culqi', [ApiCulqiWebhookController::class, 'handle']);