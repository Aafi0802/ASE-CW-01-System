<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Delivery extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'delivery_route_id', 'driver_id', 'status', 'stop_sequence', 'delivered_at', 'gps_lat', 'gps_lng', 'proof_of_delivery_path', 'delivery_notes', 'failed_reason'];
    protected $casts = ['delivered_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }
    public function deliveryRoute() { return $this->belongsTo(DeliveryRoute::class, 'delivery_route_id'); }
    public function driver() { return $this->belongsTo(User::class, 'driver_id'); }
}
