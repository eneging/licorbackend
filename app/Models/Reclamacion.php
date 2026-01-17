<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamacion extends Model
{
    use HasFactory;

     protected $table = 'reclamaciones';

    protected $fillable = [
        'codigo',
        'nombres',
        'documento_tipo',
        'documento_numero',
        'direccion',
        'telefono',
        'email',
        'tipo',
        'producto_servicio',
        'monto',
        'descripcion',
        'pedido',
        'razon_social',
        'ruc',
        'direccion_local',
        'respuesta',
        'estado',
    ];
}