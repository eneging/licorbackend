<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    
         protected $fillable = [
        'name',
        'slug',
        'image_url',
        'description',
        'is_active',
    ];

      public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /* ================================
       Mutators
    ================================= */

    protected static function booted()
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = \Str::slug($category->name);
            }
        });
    }
}