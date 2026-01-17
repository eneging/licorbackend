<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_amount',
        'discount_percent',
        'expires_at',
        'active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'active' => 'boolean',
    ];

    /**
     * Verifica si el cupón aún es válido
     */
    public function isValid(): bool
    {
        return $this->active &&
               (!$this->expires_at || now()->lt($this->expires_at));
    }

    /**
     * Calcula SOLO el descuento, no el total.
     */
    public function getDiscountValue(float $subtotal): float
    {
        if (! $this->isValid()) return 0;

        if ($this->discount_amount > 0) {
            return min($subtotal, $this->discount_amount);
        }

        if ($this->discount_percent > 0) {
            return $subtotal * ($this->discount_percent / 100);
        }

        return 0;
    }

    /**
     * Retorna el subtotal con el descuento aplicado
     */
    public function applyDiscount(float $subtotal): float
    {
        return max(0, $subtotal - $this->getDiscountValue($subtotal));
    }
}