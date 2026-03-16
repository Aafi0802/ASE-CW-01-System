<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'from_rdc_center_id',
        'to_rdc_center_id',
        'quantity',
        'status',
        'requested_by',
        'approved_by',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function fromRdcCenter(): BelongsTo
    {
        return $this->belongsTo(RdcCenter::class, 'from_rdc_center_id');
    }

    public function toRdcCenter(): BelongsTo
    {
        return $this->belongsTo(RdcCenter::class, 'to_rdc_center_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
