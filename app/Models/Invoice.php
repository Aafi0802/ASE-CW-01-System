<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['order_id', 'user_id', 'invoice_number', 'total_amount', 'amount_paid', 'status', 'due_date', 'issued_at', 'paid_at'];
    protected $casts = ['total_amount' => 'decimal:2', 'amount_paid' => 'decimal:2', 'due_date' => 'date', 'issued_at' => 'datetime', 'paid_at' => 'datetime'];

    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
