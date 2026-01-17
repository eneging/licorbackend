<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class ReclamacionStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    public function rules(): array
    {
        return [
            // Consumidor
            'nombres' => 'required|string|max:255',
            'documento_tipo' => 'required|in:DNI,CE,PAS',
            'documento_numero' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'email' => 'required|email',

            // Reclamo
            'tipo' => 'required|in:reclamo,queja',
            'producto_servicio' => 'required|string|max:255',
            'monto' => 'nullable|numeric|min:0',
            'descripcion' => 'required|string|min:10',
            'pedido' => 'required|string|min:5',
        ];
    }
}