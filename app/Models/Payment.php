<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ['invoice_id', 'order_id', 'collected_by', 'amount', 'method', 'status'];
    protected $casts = ['amount' => 'decimal:2'];

    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function collectedBy() { return $this->belongsTo(User::class, 'collected_by'); }
}
