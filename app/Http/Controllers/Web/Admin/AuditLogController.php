<?php // app/Http/Controllers/Web/Admin/AuditLogController.php
namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest();

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->action) {
            $query->where('action', 'like', "%{$request->action}%");
        }

        if ($request->model_type) {
            $query->where('auditable_type', 'like', "%{$request->model_type}%");
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50)->withQueryString();
        $users = User::role(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer'])->get();

        return view('admin.audit.index', compact('logs', 'users'));
    }
}
