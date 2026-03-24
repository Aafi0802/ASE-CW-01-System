<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['order_number', 'user_id', 'rdc_center_id', 'status', 'subtotal', 'discount_amount', 'total_amount', 'delivery_address', 'delivery_lat', 'delivery_lng'];
    protected $casts = ['total_amount' => 'decimal:2', 'subtotal' => 'decimal:2', 'discount_amount' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function delivery() { return $this->hasOne(Delivery::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function payment() { return $this->hasOne(Payment::class)->latestOfMany(); }
    public function returnRequests() { return $this->hasMany(ReturnRequest::class); }

    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
