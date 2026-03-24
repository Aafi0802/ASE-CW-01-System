<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryRoute extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['rdc_center_id', 'driver_id', 'vehicle_id', 'scheduled_date', 'status', 'created_by'];
    protected $casts = ['scheduled_date' => 'date'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function driver() { return $this->belongsTo(User::class, 'driver_id'); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function deliveries() { return $this->hasMany(Delivery::class); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
