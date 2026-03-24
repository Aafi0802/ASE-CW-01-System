<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use OwenIt\Auditing\Contracts\Auditable;

class User extends Authenticatable implements Auditable
{
    use HasFactory;
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'name', 'email', 'password', 'is_active', 'rdc_center_id', 'role_id'
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];
    
    // Support web guard for Spatie
    protected $guard_name = 'web';

    public function primaryRole() { return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id'); }
    public function rdcCenter() { return $this->belongsTo(RdcCenter::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function deliveries() { return $this->hasMany(Delivery::class, 'driver_id'); }
    public function collectedPayments() { return $this->hasMany(Payment::class, 'collected_by'); }

    public function scopeActive($query) { return $query->where('is_active', true); }
}
