<?php
namespace App\Models;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // Spatie Role already handles relationships to Permissions and Users
    protected $fillable = ['name', 'guard_name'];
}
