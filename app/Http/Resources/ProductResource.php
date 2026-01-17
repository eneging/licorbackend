<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,

            // 🔥 IMPORTANTE: forzar a número
            'price'       => (float) $this->price,
            'offer_price' => $this->offer_price !== null
                ? (float) $this->offer_price
                : null,

            'stock'       => (int) $this->stock,

            // 🔥 IMPORTANTE: forzar boolean
            'is_offer'    => (bool) $this->is_offer,
            'is_active'   => (bool) $this->is_active,

            // Imagen
            'image_url'   => $this->image_url,

            // Categoría (safe)
            'category' => $this->category ? [
                'id'   => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,
        ];
    }
}