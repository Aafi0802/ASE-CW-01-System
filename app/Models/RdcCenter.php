<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RdcCenter extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'code', 'manager_id', 'latitude', 'longitude', 'address'];

    public function manager() { return $this->belongsTo(User::class, 'manager_id'); }
    public function users() { return $this->hasMany(User::class); }
    public function inventories() { return $this->hasMany(Inventory::class); }
    public function stockTransfersFrom() { return $this->hasMany(StockTransfer::class, 'from_rdc_id'); }
    public function stockTransfersTo() { return $this->hasMany(StockTransfer::class, 'to_rdc_id'); }
    public function orders() { return $this->hasMany(Order::class); }
    public function deliveryRoutes() { return $this->hasMany(DeliveryRoute::class); }
    public function vehicles() { return $this->hasMany(Vehicle::class); }
}
