<?php

namespace App\Services;

class CommissionService
{
    public function calculate(float $subtotal): float
    {
        // Ejemplo: 10% comisión
        return round($subtotal * 0.10, 2);
    }
}