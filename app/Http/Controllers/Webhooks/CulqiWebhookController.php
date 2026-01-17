<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CulqiWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('X-Culqi-Signature');
        $payload   = $request->getContent();
        $secret    = config('services.culqi.webhook_secret');

        // 1️⃣ Validar que exista firma
        if (! $signature || ! $secret) {
            Log::warning('Webhook Culqi sin firma');
            return response()->json(['message' => 'Firma faltante'], Response::HTTP_UNAUTHORIZED);
        }

        // 2️⃣ Generar firma esperada
        $expectedSignature = hash_hmac('sha256', $payload, $secret);

        // 3️⃣ Comparar firmas
        if (! hash_equals($expectedSignature, $signature)) {
            Log::error('Firma Culqi inválida', [
                'expected' => $expectedSignature,
                'received' => $signature,
            ]);

            return response()->json(['message' => 'Firma inválida'], Response::HTTP_UNAUTHORIZED);
        }

        // 4️⃣ Payload seguro (ya validado)
        $event = $request->input('type');
        $data  = $request->input('data');

        if (! $event || ! $data || empty($data['id'])) {
            return response()->json(['message' => 'Payload inválido'], Response::HTTP_BAD_REQUEST);
        }

        $chargeId = $data['id'];

        $payment = Payment::where('transaction_id', $chargeId)->first();

        if (! $payment) {
            // Puede llegar antes que el response normal
            return response()->json(['message' => 'Pago no registrado aún'], Response::HTTP_OK);
        }

        // 5️⃣ Evitar reprocesar
        if ($payment->status === 'approved') {
            return response()->json(['message' => 'Pago ya procesado'], Response::HTTP_OK);
        }

        // 6️⃣ Procesar evento
        if ($event === 'charge.succeeded') {
            $payment->update([
                'status' => 'approved',
                'raw_response' => $request->all(),
            ]);

            $payment->order->update([
                'status' => 'paid',
            ]);
        }

        if ($event === 'charge.failed') {
            $payment->update([
                'status' => 'rejected',
                'raw_response' => $request->all(),
            ]);

            // 👉 AQUÍ luego devolverás stock
        }

        return response()->json(['message' => 'Webhook procesado'], Response::HTTP_OK);
    }
}