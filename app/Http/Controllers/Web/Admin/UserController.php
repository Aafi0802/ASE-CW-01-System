<?php // app/Http/Controllers/Web/Admin/UserController.php
namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);
        $query = User::with(['roles', 'rdcCenter']);

        if ($request->role) {
            $query->role($request->role);
        }

        if ($request->rdc_center_id) {
            $query->where('rdc_center_id', $request->rdc_center_id);
        }

        if ($request->search) {
            $query->where(fn($q) => $q->where('name', 'like', "%{$request->search}%")
                                      ->orWhere('email', 'like', "%{$request->search}%"));
        }

        $users = $query->paginate(20)->withQueryString();
        $roles = Role::all();
        $rdcCenters = RdcCenter::all();

        return view('admin.users.index', compact('users', 'roles', 'rdcCenters'));
    }

    public function create(): View
    {
        $roles      = Role::all();
        $rdcCenters = RdcCenter::where('is_active', true)->get();
        return view('admin.users.create', compact('roles', 'rdcCenters'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8|confirmed',
            'role'          => 'required|exists:roles,name',
            'rdc_center_id' => 'nullable|exists:rdc_centers,id',
            'phone'         => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'rdc_center_id' => $request->rdc_center_id,
            'phone'         => $request->phone,
            'is_active'     => true,
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} created successfully.");
    }

    public function edit(User $user): View
    {
        $roles      = Role::all();
        $rdcCenters = RdcCenter::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'roles', 'rdcCenters'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password'      => 'nullable|min:8|confirmed',
            'role'          => 'required|exists:roles,name',
            'rdc_center_id' => 'nullable|exists:rdc_centers,id',
            'phone'         => 'nullable|string|max:20',
        ]);

        $user->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'rdc_center_id' => $request->rdc_center_id,
            'phone'         => $request->phone,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} updated successfully.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', "User deleted successfully.");
    }

    public function toggleActive(User $user): RedirectResponse
    {
        $this->authorize('toggleActive', $user);

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        
        return back()->with('success', "User {$user->name} has been {$status}.");
    }
}
