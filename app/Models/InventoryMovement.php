<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryMovement extends Model
{
    use HasFactory;
    protected $fillable = ['rdc_center_id', 'product_id', 'user_id', 'type', 'quantity', 'reference_type', 'reference_id', 'notes'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function performedBy() { return $this->belongsTo(User::class, 'user_id'); }
    public function reference() { return $this->morphTo(); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
