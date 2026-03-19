<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PermissionsController extends Controller
{
    public function __invoke(): View
    {
        $roles = config('isdn_permissions.roles');
        $matrix = config('isdn_permissions.matrix');

        return view('isdn.admin.permissions', compact('roles', 'matrix'));
    }
}
