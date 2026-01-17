<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CulqiPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // Permitir a todos (ya proteges la ruta con auth:sanctum)
    }

    
       public function rules()
    {
        return [
            'order_id'    => 'required|integer|exists:orders,id',
            'token'       => 'required|string',
            'email'       => 'required|email',
           'source_type' => 'required|in:card,yape', // <--- Validamos que sea uno de estos dos
            'address'     => 'nullable|string',
            'phone'       => 'nullable|string',
            'first_name'  => 'nullable|string',
            'last_name'   => 'nullable|string',

            // 👇 AGREGA ESTO para permitir el DNI y los datos extra
        'metadata'    => 'nullable|array',
        ];
    
    }
}