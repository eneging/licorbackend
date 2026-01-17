<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReclamacionStoreRequest;
use App\Models\Reclamacion;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReclamacionConfirmacion;
use Illuminate\Support\Facades\Log;

class ReclamacionController extends Controller
{
    public function store(ReclamacionStoreRequest $request)
    {
        // 1️⃣ Generar código único
        $codigo = 'LR-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));

        // 2️⃣ Guardar reclamo en la BD
        $reclamacion = Reclamacion::create([
            'codigo' => $codigo,

            // Consumidor
            'nombres' => $request->nombres,
            'documento_tipo' => $request->documento_tipo,
            'documento_numero' => $request->documento_numero,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'email' => $request->email,

            // Reclamo
            'tipo' => $request->tipo,
            'producto_servicio' => $request->producto_servicio,
            'monto' => $request->monto,
            'descripcion' => $request->descripcion,
            'pedido' => $request->pedido,

            // Proveedor (FIJO por ley)
            'razon_social' => 'BAR PUERTO RICO',
            'ruc' => '20481234567',
            'direccion_local' => 'Ica – Perú',

            'estado' => 'pendiente',
        ]);

        // 3️⃣ Enviar correo (NO rompe la API si falla)
        try {
            Mail::to($reclamacion->email)
                ->send(new ReclamacionConfirmacion($reclamacion));
        } catch (\Throwable $e) {
            Log::error('Error enviando correo del Libro de Reclamaciones', [
                'reclamacion_id' => $reclamacion->id,
                'email' => $reclamacion->email,
                'error' => $e->getMessage(),
            ]);
        }

        // 4️⃣ Respuesta JSON para Next.js
        return response()->json([
            'success' => true,
            'message' => 'Reclamo registrado correctamente',
            'codigo' => $codigo,
        ], 201);
    }
}