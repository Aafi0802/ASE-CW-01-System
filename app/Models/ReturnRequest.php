<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReturnRequest extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'user_id', 'rdc_center_id', 'reason', 'status', 'reviewed_by', 'reviewed_at', 'reviewer_notes'];

    public function order() { return $this->belongsTo(Order::class); }
    public function customer() { return $this->belongsTo(User::class, 'user_id'); }
    public function items() { return $this->hasMany(ReturnItem::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
}
