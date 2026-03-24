<?php
namespace App\Models;
use OwenIt\Auditing\Models\Audit;

class AuditLog extends Audit
{
    protected $table = 'audit_logs';

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}
