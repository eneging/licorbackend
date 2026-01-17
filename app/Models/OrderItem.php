<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'commission',
        'quantity',
        'subtotal',
        'commission_subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'commission' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'commission_subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::creating(function ($item) {
            $product = $item->product;

            if (! $product) return;

            $item->product_name = $product->name;
            $item->price = $product->price;
            $item->commission = $product->commission;
            $item->subtotal = $item->price * $item->quantity;
            $item->commission_subtotal = $item->commission * $item->quantity;
        });
    }
}
