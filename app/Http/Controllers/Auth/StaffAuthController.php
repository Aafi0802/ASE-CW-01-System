<?php // app/Http/Controllers/Auth/StaffAuthController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class StaffAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->intended('/staff/dashboard'); // Fallback
        }
        return view('auth.staff-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $key = 'login.' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => ["Too many login attempts. Please try again in {$seconds} seconds."],
            ]);
        }

        if (Auth::guard('web')->attempt($request->only('email', 'password'))) {
            RateLimiter::clear($key);
            
            $user = Auth::guard('web')->user();
            $allowedRoles = ['rdc_manager', 'rdc_clerk', 'logistics_officer', 'hq_admin', 'hq_manager'];
            
            if (!$user->hasAnyRole($allowedRoles)) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Unauthorised role']);
            }

            $request->session()->regenerate();

            if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->hasAnyRole(['rdc_manager', 'rdc_clerk'])) {
                return redirect()->intended('/staff/rdc/dashboard');
            } elseif ($user->hasRole('logistics_officer')) {
                return redirect()->intended('/staff/logistics/routes');
            }
        }

        RateLimiter::hit($key, 60);

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('staff.login');
    }
}
