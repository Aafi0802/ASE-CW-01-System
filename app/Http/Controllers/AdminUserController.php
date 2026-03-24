<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\RdcCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);

        $query = User::with(['role', 'rdcCenter']);
        
        if ($request->primaryRole) {
            $query->whereHas('role', function($q) use ($request) {
                $q->where('slug', $request->primaryRole);
            });
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->latest()->paginate(20);
        $roles = Role::all();
        
        return view('isdn.admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        $roles = Role::all();
        $rdcCenters = RdcCenter::all();
        return view('isdn.admin.users.form', compact('roles', 'rdcCenters'));
    }

    public function store(Request $request)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
            'rdc_center_id' => ['nullable', 'exists:rdc_centers,id'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'rdc_center_id' => $request->rdc_center_id,
        ]);

        return redirect()->route('admin.users.index')->with('status', 'User created successfully.');
    }

    public function edit(User $user)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        $roles = Role::all();
        $rdcCenters = RdcCenter::all();
        return view('isdn.admin.users.form', compact('user', 'roles', 'rdcCenters'));
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
            'rdc_center_id' => ['nullable', 'exists:rdc_centers,id'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->rdc_center_id = $request->rdc_center_id;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('status', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->user()?->primaryRole?->slug !== 'admin') abort(403);
        if ($user->id === auth()->id()) return back()->with('error', 'You cannot delete yourself.');
        $user->delete();
        return back()->with('status', 'User removed.');
    }
}
