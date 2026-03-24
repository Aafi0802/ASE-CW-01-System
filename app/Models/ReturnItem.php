<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReturnItem extends Model
{
    use HasFactory;
    protected $fillable = ['return_request_id', 'order_item_id', 'product_id', 'quantity', 'condition'];

    public function returnRequest() { return $this->belongsTo(ReturnRequest::class); }
    public function orderItem() { return $this->belongsTo(OrderItem::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
