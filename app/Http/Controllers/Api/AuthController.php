<?php // app/Http/Controllers/Api/AuthController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string',
            'business_name' => 'required|string',
            'address' => 'required|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        
        // Save additional fields depending on your schema. Since the prompt states registering retail_customer,
        // we'll assign the role.
        $role = \Spatie\Permission\Models\Role::findByName('retail_customer', 'sanctum');
        $user->assignRole($role);
        $user->role_id = $role->id;
        $user->save();

        $token = $user->createToken('auth_token', ['retail_customer'])->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer'
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        // Check if user has Driver or Retail Customer role
        $allowed = ['driver', 'retail_customer'];
        $userRole = null;
        
        foreach ($allowed as $role) {
            if ($user->hasRole($role)) {
                $userRole = $role;
                break;
            }
        }

        if (!$userRole) {
            return response()->json(['message' => 'Portal mismatch'], 403);
        }

        // Revoke all previous tokens for this device_name
        $user->tokens()->where('name', $request->device_name)->delete();

        $token = $user->createToken($request->device_name, [$userRole])->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
            'role' => $userRole
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out'], 200);
    }

    public function me(Request $request)
    {
        $user = $request->user()->load('rdcCenter');
        // Simple way to get the primary role of the user
        $role = $user->roles()->first()->name ?? null;
        
        return response()->json([
            'user' => $user,
            'role' => $role,
            'rdc_center' => $user->rdcCenter,
        ], 200);
    }

    public function refreshToken(Request $request)
    {
        $user = $request->user();
        $currentToken = $user->currentAccessToken();
        $abilities = $currentToken->abilities;
        $name = $currentToken->name;

        $currentToken->delete();
        
        $newToken = $user->createToken($name, $abilities)->plainTextToken;

        return response()->json([
            'token' => $newToken
        ], 200);
    }
}
