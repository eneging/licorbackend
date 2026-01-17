<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // ✅ 1. VALIDACIÓN ACTUALIZADA
        // Ahora validamos que lleguen la dirección y el teléfono del formulario
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:culqi,yape,plin',
            
            // 👇 Nuevos campos obligatorios
            'address' => 'required|string|min:5',
            'phone'   => 'required|string|min:9',
        ]);

        $user = $request->user();

        return DB::transaction(function () use ($data, $user) {

            $subtotal = 0;
            $items = [];

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stock insuficiente para {$product->name}",
                        'data' => null,
                        'errors' => null,
                    ], 400);
                }

                $lineTotal = $product->price * $item['quantity'];
                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'total' => $lineTotal,
                ];

                // 🔒 Reservar stock
                $product->decrement('stock', $item['quantity']);
            }

            $discount = 0;
            $total = $subtotal - $discount;

            // 🧾 2. CREAR ORDEN CON DATOS DEL FORMULARIO
            $order = Order::create([
                'user_id' => $user->id,
                'user_name' => $user->name,
                
                // 👇 Usamos los datos que vienen del CheckoutPage
                // Nota: Asegúrate que tus columnas en la BD se llamen 'phone' y 'address'
                // Si se llaman 'user_phone' y 'user_address', cámbialo aquí a la izquierda.
                'user_phone' => $data['phone'],     
                'user_address' => $data['address'], 
                
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            // 💳 PAGO PENDIENTE
            Payment::create([
                'order_id' => $order->id,
                'provider' => $data['payment_method'],
                'status' => 'pending',
                'amount' => $total,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Orden creada correctamente',
                'data' => [
                    'order_id' => $order->id,
                    'total' => $total,
                    'status' => 'pending',
                ],
                'errors' => null,
            ], 201);
        });
    }
}