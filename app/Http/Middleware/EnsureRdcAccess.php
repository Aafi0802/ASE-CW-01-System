<?php // app/Http/Middleware/EnsureRdcAccess.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureRdcAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
            return $next($request);
        }

        $rdcId = $request->route('rdc_id');
        
        if ($rdcId && $user->rdc_center_id != $rdcId) {
            abort(403, 'RDC access denied');
        }

        return $next($request);
    }
}
