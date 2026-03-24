<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promotion extends Model
{
    use HasFactory;
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'description', 'discount_type', 'discount_value', 'start_date', 'end_date', 'is_active'];
    protected $casts = [
        'discount_value' => 'decimal:2', 
        'start_date' => 'date', 
        'end_date' => 'date', 
        'is_active' => 'boolean'
    ];

    public function products() { return $this->belongsToMany(Product::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    
    public function scopeActive($query) { 
        return $query->where('is_active', true)
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now()); 
    }
}
