<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CulqiPaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CulqiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class PaymentController extends Controller
{
    public function payWithCulqi(
        CulqiPaymentRequest $request,
        CulqiService $culqiService
    ) {
        /**
         * --------------------------------------------------
         * 1. DATOS VALIDADOS
         * --------------------------------------------------
         */
        $validated = $request->validated();

        $order = Order::find($validated['order_id']);

        // 🔐 Seguridad: orden debe existir
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Orden no encontrada'
            ], 404);
        }

        // 🔐 Seguridad: solo órdenes pendientes
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'La orden ya fue procesada o pagada'
            ], 400);
        }

        // 🔐 Seguridad: debe existir un pago pendiente
        $payment = Payment::where('order_id', $order->id)
            ->where('status', 'pending')
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró un pago pendiente para esta orden'
            ], 400);
        }

        /**
         * --------------------------------------------------
         * 2. NORMALIZAR MÉTODO DE PAGO
         * --------------------------------------------------
         */
        $sourceType = $validated['source_type'];

        // Fallback seguro
        if (!in_array($sourceType, ['card', 'yape', 'billetera'])) {
            $sourceType = 'card';
        }

        try {
            DB::beginTransaction();

            /**
             * --------------------------------------------------
             * 3. PAYLOAD BASE (COMÚN)
             * --------------------------------------------------
             */
            $payload = [
                'amount'        => (int) round($order->total * 100),
                'currency_code' => 'PEN',
                'email'         => $validated['email'],
                'source_id'     => $validated['token'],
                'description'   => "Orden #{$order->id} - Puerto Rico Restobar",

                'metadata' => [
                    'order_id'     => (string) $order->id,
                    'client_id'    => (string) ($order->user_id ?? 'guest'),
                    'payment_type' => $sourceType,
                ],
            ];

            /**
             * --------------------------------------------------
             * 4. LÓGICA ESPECÍFICA POR MÉTODO
             * --------------------------------------------------
             */

            // ❌ NUNCA enviar cuotas ni antifraude si NO es tarjeta
            if ($sourceType !== 'card') {
                unset($payload['installments']);
                unset($payload['antifraud_details']);
            }

            /**
             * -------------------------------
             * TARJETA
             * -------------------------------
             */
            if ($sourceType === 'card') {
                $payload['installments'] = 0;

                $address = $validated['address'] ?? $order->user_address;

                if (empty($address) || strlen($address) < 5) {
                    throw new Exception(
                        'El pago con tarjeta requiere una dirección válida.'
                    );
                }

                $payload['antifraud_details'] = [
                    'address'        => $address,
                    'address_city'   => $validated['city'] ?? 'LIMA',
                    'country_code'   => 'PE',
                    'first_name'     => $validated['first_name'] ?? 'Cliente',
                    'last_name'      => $validated['last_name'] ?? 'Web',
                    'phone_number'   => $validated['phone'] ?? '999999999',
                ];
            }

            /**
             * -------------------------------
             * YAPE / BILLETERA
             * -------------------------------
             */
            else {
                // 🚨 CRÍTICO: Culqi se rompe si recibe estos campos
                unset($payload['installments']);
                unset($payload['antifraud_details']);
            }

            /**
             * --------------------------------------------------
             * 5. EJECUTAR COBRO EN CULQI
             * --------------------------------------------------
             */
            $charge = $culqiService->createCharge($payload);

            if (!isset($charge['id'])) {
                throw new Exception(
                    'Respuesta inesperada de Culqi: ' . json_encode($charge)
                );
            }

            /**
             * --------------------------------------------------
             * 6. ACTUALIZAR BD (ÉXITO)
             * --------------------------------------------------
             */
            $payment->update([
                'status'         => 'approved',
                'transaction_id' => $charge['id'],
                'raw_response'   => json_encode($charge),
            ]);

            $order->update([
                'status' => 'paid'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pago aprobado correctamente',
                'data' => [
                    'transaction_id' => $charge['id'],
                    'order_id'       => $order->id,
                    'method'         => $sourceType,
                ],
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            /**
             * --------------------------------------------------
             * 7. LOG TÉCNICO (BACKEND)
             * --------------------------------------------------
             */
            Log::error(
                "❌ Error Pago Culqi | Orden #{$order->id}",
                [
                    'message'     => $e->getMessage(),
                    'source_type' => $sourceType,
                    'email'       => $validated['email'],
                ]
            );

            /**
             * --------------------------------------------------
             * 8. LIMPIAR MENSAJE PARA FRONTEND
             * --------------------------------------------------
             */
            $msg = $e->getMessage();
            $culqiCode = null;

            $jsonError = json_decode($msg, true);
            if (is_array($jsonError)) {
                if (isset($jsonError['user_message'])) {
                    $msg = $jsonError['user_message'];
                }
                if (isset($jsonError['code'])) {
                    $culqiCode = $jsonError['code'];
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'No se pudo procesar el pago',
                'errors'  => $msg,
                'debug_info' => [
                    'received_type' => $sourceType,
                    'culqi_code'    => $culqiCode,
                    'raw_error'     => $e->getMessage(),
                ],
            ], 400);
        }
    }
}