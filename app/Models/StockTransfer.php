<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransfer extends Model
{
    use HasFactory;
    protected $fillable = ['from_rdc_id', 'to_rdc_id', 'status', 'notes', 'requested_by', 'approved_by', 'approved_at', 'dispatched_at', 'dispatched_by', 'received_at', 'received_by'];
    protected $casts = [
        'approved_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    public function fromRdc() { return $this->belongsTo(RdcCenter::class, 'from_rdc_id'); }
    public function toRdc() { return $this->belongsTo(RdcCenter::class, 'to_rdc_id'); }
    public function items() { return $this->hasMany(StockTransferItem::class); }
    public function requestedBy() { return $this->belongsTo(User::class, 'requested_by'); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
    
    public function scopeForCurrentRdc($query) {
        if (auth()->check() && auth()->user()->rdc_center_id) {
            $rdcId = auth()->user()->rdc_center_id;
            return $query->where(function($q) use ($rdcId) {
                $q->where('from_rdc_id', $rdcId)->orWhere('to_rdc_id', $rdcId);
            });
        }
        return $query;
    }
}
