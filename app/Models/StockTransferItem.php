<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransferItem extends Model
{
    use HasFactory;
    protected $fillable = ['stock_transfer_id', 'product_id', 'quantity_requested', 'quantity_sent', 'quantity_received'];

    public function stockTransfer() { return $this->belongsTo(StockTransfer::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
