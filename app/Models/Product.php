<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'description',
        'image',
        'price',
        'promo_price',
        'promo_starts_at',
        'promo_ends_at',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'promo_starts_at' => 'datetime',
        'promo_ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'effective_price',
    ];

    public function getEffectivePriceAttribute(): string
    {
        $now = now();
        $promoActive = $this->promo_price !== null
            && ($this->promo_starts_at === null || $this->promo_starts_at <= $now)
            && ($this->promo_ends_at === null || $this->promo_ends_at >= $now);

        return (string) ($promoActive ? $this->promo_price : $this->price);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
