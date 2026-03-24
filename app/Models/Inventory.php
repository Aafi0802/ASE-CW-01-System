<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories';
    protected $fillable = ['rdc_center_id', 'product_id', 'quantity', 'quantity_on_hand', 'quantity_available', 'quantity_reserved', 'reorder_level', 'reorder_quantity'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function inventoryMovements() { 
        return $this->hasMany(InventoryMovement::class, 'product_id', 'product_id')
                    ->where('rdc_center_id', $this->rdc_center_id); 
    }

    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
