<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;


   protected $casts = [
        'raw_response' => 'array',
    ];

    protected $fillable = [
        'order_id',
        'provider',
        'wallet',
        'status',
        'amount',
        'transaction_id',
        'raw_response',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}