<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'sku', 'barcode', 'description', 'price', 
        'promo_price', 'promo_starts_at', 'promo_ends_at', 
        'category_id', 'image', 'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'promo_starts_at' => 'datetime',
        'promo_ends_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    public function getUnitPriceAttribute()
    {
        return $this->price;
    }

    public function getEffectivePriceAttribute()
    {
        if ($this->promo_price && $this->promo_starts_at && $this->promo_ends_at) {
            if ($this->promo_starts_at->isPast() && $this->promo_ends_at->isFuture()) {
                return $this->promo_price;
            }
        }
        return $this->price;
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function inventories() { return $this->hasMany(Inventory::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function stockTransferItems() { return $this->hasMany(StockTransferItem::class); }
    public function promotions() { return $this->belongsToMany(Promotion::class); }
}
