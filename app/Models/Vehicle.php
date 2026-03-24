<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['rdc_center_id', 'license_plate', 'type', 'capacity', 'is_active'];
    protected $casts = ['capacity' => 'decimal:2', 'is_active' => 'boolean'];

    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function deliveryRoutes() { return $this->hasMany(DeliveryRoute::class); }
    
    public function currentRoute()
    {
        return $this->hasOne(DeliveryRoute::class)->whereIn('status', ['scheduled', 'in_transit'])->latest();
    }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            return $query->where('rdc_center_id', auth()->user()->rdc_center_id);
        }
        return $query;
    }
}
