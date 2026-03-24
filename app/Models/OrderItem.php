<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'product_id', 'promotion_id', 'quantity', 'unit_price', 'line_total'];
    protected $casts = ['unit_price' => 'decimal:2', 'line_total' => 'decimal:2'];

    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function promotion() { return $this->belongsTo(Promotion::class); }
}
