<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use CloudinaryLabs\CloudinaryLaravel\MediaAlly;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Product extends Model
{
    use HasFactory, MediaAlly;

      protected $casts = [
        'price'       => 'decimal:2',
        'offer_price' => 'decimal:2',
        'is_offer'    => 'boolean',
        'is_active'   => 'boolean',
        'stock'       => 'integer',
    ];


    protected $fillable = [
            'name',
        'slug',
        'description',
        'price',
        'offer_price',
        'commission',
        'stock',
        'image_url',
        'category_id',
        'is_offer',
        'is_active',
    ];

    // =====================
    // 🔗 Relaciones
    // =====================

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // =====================
    // ⚙️ Boot
    // =====================

    protected static function booted()
    {
        // Slug automático
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        // Invalidar cache cuando cambia un producto
        static::saved(fn () => Cache::flush());
        static::deleted(fn () => Cache::flush());
    }

    // =====================
    // 🖼️ Imagen Cloudinary
    // =====================

    public function setImageUrlAttribute($value)
    {
        if ($value instanceof TemporaryUploadedFile) {
            $uploaded = cloudinary()->upload(
                $value->getRealPath(),
                ['folder' => 'products']
            );

            $this->attributes['image_url'] = $uploaded->getSecurePath();
        } else {
            $this->attributes['image_url'] = $value;
        }
    }
}