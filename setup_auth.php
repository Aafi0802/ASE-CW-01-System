<?php

// Directories
$dirs = [
    __DIR__ . '/app/Http/Controllers/Auth',
    __DIR__ . '/app/Http/Controllers/Api',
    __DIR__ . '/app/Http/Middleware',
    __DIR__ . '/resources/views/auth',
    __DIR__ . '/resources/views/admin',
    __DIR__ . '/resources/views/staff/rdc',
    __DIR__ . '/resources/views/staff/orders',
    __DIR__ . '/resources/views/staff/logistics',
    __DIR__ . '/tests/Feature/Auth',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) mkdir($dir, 0777, true);
}

$files = [
    // StaffAuthController
    'app/Http/Controllers/Auth/StaffAuthController.php' => <<<'EOT'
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
            } elseif ($user->hasRole('rdc_manager')) {
                return redirect()->intended('/staff/rdc/dashboard');
            } elseif ($user->hasRole('rdc_clerk')) {
                return redirect()->intended('/staff/orders');
            } elseif ($user->hasRole('logistics_officer')) {
                return redirect()->intended('/staff/logistics/dashboard');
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
EOT,

    // ApiAuthController
    'app/Http/Controllers/Api/AuthController.php' => <<<'EOT'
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
EOT,

    // RoleMiddleware
    'app/Http/Middleware/RoleMiddleware.php' => <<<'EOT'
<?php // app/Http/Middleware/RoleMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect('/staff/login');
        }

        $rolesArray = explode(',', $roles);
        
        if (!Auth::user()->hasAnyRole($rolesArray)) {
            abort(403, 'Unauthorised');
        }

        return $next($request);
    }
}
EOT,

    // EnsureRdcAccess
    'app/Http/Middleware/EnsureRdcAccess.php' => <<<'EOT'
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
EOT,

    // Blade files
    'resources/views/auth/staff-login.blade.php' => <<<'EOT'
{{-- resources/views/auth/staff-login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISDN Staff Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">ISDN</h1>
        <form method="POST" action="/staff/login">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('email') }}" required>
                @error('email')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">Sign in</button>
        </form>
    </div>
</body>
</html>
EOT,

    'resources/views/admin/dashboard.blade.php' => <<<'EOT'
{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Welcome, {{ Auth::user()->name }}</h1>
        <div class="flex items-center gap-4">
            <span class="bg-blue-200 text-blue-800 py-1 px-3 rounded-full text-sm font-semibold">{{ Auth::user()->roles->first()->name ?? 'Admin' }}</span>
            <form method="POST" action="{{ route('staff.logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
            </form>
        </div>
    </div>
    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Total Orders</h2><p class="text-3xl mt-2">1,234</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Total Users</h2><p class="text-3xl mt-2">85</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Total RDCs</h2><p class="text-3xl mt-2">5</p></div>
    </div>
</body>
</html>
EOT,

    'resources/views/staff/rdc/dashboard.blade.php' => <<<'EOT'
{{-- resources/views/staff/rdc/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RDC Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Welcome, {{ Auth::user()->name }} ({{ Auth::user()->rdcCenter->name ?? 'No RDC' }})</h1>
        <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
        </form>
    </div>
    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Today's Orders</h2><p class="text-3xl mt-2">42</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Stock Alerts</h2><p class="text-3xl mt-2">3</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Pending Transfers</h2><p class="text-3xl mt-2">1</p></div>
    </div>
</body>
</html>
EOT,

    'resources/views/staff/orders/index.blade.php' => <<<'EOT'
{{-- resources/views/staff/orders/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Orders</h1>
        <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
        </form>
    </div>
    <div class="bg-white rounded shadow p-6">
        <table class="w-full text-left">
            <thead>
                <tr><th class="pb-4">Order ID</th><th class="pb-4">Customer</th><th class="pb-4">Status</th><th class="pb-4">Total</th></tr>
            </thead>
            <tbody>
                <tr><td colspan="4" class="text-center text-gray-500 pt-4">No orders currently available.</td></tr>
            </tbody>
        </table>
    </div>
</body>
</html>
EOT,

    'resources/views/staff/logistics/dashboard.blade.php' => <<<'EOT'
{{-- resources/views/staff/logistics/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logistics Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Logistics</h1>
        <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Logout</button>
        </form>
    </div>
    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Today's Routes</h2><p class="text-3xl mt-2">12</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Vehicles Available</h2><p class="text-3xl mt-2">4</p></div>
        <div class="bg-white p-6 rounded shadow"><h2 class="text-xl font-bold">Drivers On Duty</h2><p class="text-3xl mt-2">8</p></div>
    </div>
</body>
</html>
EOT,

    // Tests
    'tests/Feature/Auth/StaffAuthTest.php' => <<<'EOT'
<?php // tests/Feature/Auth/StaffAuthTest.php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function() {
    // Seed essential roles if they don't exist
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hq_admin', 'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_clerk', 'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
});

it('shows the staff login page', function () {
    $response = $this->get('/staff/login');
    $response->assertStatus(200);
});

it('logs in a valid rdc_clerk and redirects to orders', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);
    $user->assignRole('rdc_clerk');

    $response = $this->post('/staff/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/staff/orders');
    $this->assertAuthenticatedAs($user, 'web');
});

it('logs in a valid hq_admin and redirects to admin dashboard', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);
    $user->assignRole('hq_admin');

    $response = $this->post('/staff/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($user, 'web');
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);
    $user->assignRole('hq_admin');

    $response = $this->post('/staff/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest('web');
});

it('blocks a retail_customer from staff login', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);
    $user->assignRole('retail_customer'); // sanctum guard role

    $response = $this->post('/staff/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest('web');
});

it('logs out successfully', function () {
    $user = User::factory()->create();
    $user->assignRole('hq_admin');
    
    $this->actingAs($user, 'web');

    $response = $this->post('/staff/logout');
    
    $response->assertRedirect('/staff/login');
    $this->assertGuest('web');
});
EOT,

    'tests/Feature/Auth/ApiAuthTest.php' => <<<'EOT'
<?php // tests/Feature/Auth/ApiAuthTest.php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

beforeEach(function() {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_clerk', 'guard_name' => 'web']);
});

it('registers a new retail customer via API', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Test Customer',
        'email' => 'test@newcustomer.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
        'phone' => '+94770000000',
        'business_name' => 'Test Store',
        'address' => '123 Test Street'
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['user', 'token']);
});

it('logs in a retail customer via API', function () {
    $user = User::factory()->create([
        'password' => Hash::make('Password@123'),
    ]);
    $user->assignRole('retail_customer');

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'Password@123',
        'device_name' => 'TestDevice'
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure(['token', 'role']);
});

it('blocks a staff user from API login', function () {
    $user = User::factory()->create([
        'password' => Hash::make('Password@123'),
    ]);
    $user->assignRole('rdc_clerk');

    $response = $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'Password@123',
        'device_name' => 'TestDevice'
    ]);

    $response->assertStatus(403);
});

it('returns authenticated user on /api/auth/me', function () {
    $user = User::factory()->create();
    $user->assignRole('retail_customer');
    Sanctum::actingAs($user, ['retail_customer']);

    $response = $this->getJson('/api/auth/me');

    $response->assertStatus(200)
        ->assertJsonStructure(['user', 'role']);
});

it('logs out via API and invalidates token', function () {
    $user = User::factory()->create();
    $user->assignRole('retail_customer');
    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => "Bearer $token",
    ])->postJson('/api/auth/logout');

    $response->assertStatus(200);

    // Verify token is deleted
    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
    ]);
});
EOT,
];

foreach ($files as $path => $content) {
    file_put_contents(__DIR__ . '/' . $path, $content);
}

// Modify Configs and Routes
$authPath = __DIR__ . '/config/auth.php';
$authContent = file_get_contents($authPath);
if (strpos($authContent, "'driver' => 'sanctum'") === false) {
    $authContent = str_replace(
        "'api' => [",
        "'api' => [\n            'driver' => 'sanctum',\n            'provider' => 'users',\n        ], //",
        $authContent
    );
    // if above failed to match, we fallback to regex
    if (strpos($authContent, "'driver' => 'sanctum'") === false) {
       $authContent = preg_replace('/(\'guards\' => \[)/', "$1\n        'api' => [\n            'driver' => 'sanctum',\n            'provider' => 'users',\n        ],", $authContent);
    }
    file_put_contents($authPath, $authContent);
}

$bootstrapAppPath = __DIR__ . '/bootstrap/app.php';
$appContent = file_get_contents($bootstrapAppPath);
if (strpos($appContent, 'RoleMiddleware::class') === false) {
    $replacement = <<<'EOT'
->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'rdc.access' => \App\Http\Middleware\EnsureRdcAccess::class,
        ]);
        
        $middleware->api(append: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
    })
EOT;
    $appContent = preg_replace('/->withMiddleware\(function \(Middleware \$middleware\) \{\s*\}\)/', $replacement, $appContent);
    file_put_contents($bootstrapAppPath, $appContent);
}

// Routes
$webRoutePath = __DIR__ . '/routes/web.php';
$webContent = file_get_contents($webRoutePath);
if (strpos($webContent, 'StaffAuthController') === false) {
    $webAddition = <<<'EOT'

use App\Http\Controllers\Auth\StaffAuthController;

// Public auth routes
Route::get('/staff/login',  [StaffAuthController::class, 'showLoginForm'])->name('staff.login');
Route::post('/staff/login', [StaffAuthController::class, 'login']);
Route::post('/staff/logout',[StaffAuthController::class, 'logout'])->name('staff.logout')->middleware('auth');

// Admin portal
Route::prefix('admin')->middleware(['auth', 'role:hq_admin,hq_manager'])->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
});

// Staff portal
Route::prefix('staff')->middleware(['auth', 'role:rdc_manager,rdc_clerk,logistics_officer'])->group(function () {
    Route::get('/rdc/dashboard',        fn() => view('staff.rdc.dashboard'))->name('staff.rdc.dashboard');
    Route::get('/orders',               fn() => view('staff.orders.index'))->name('staff.orders.index');
    Route::get('/logistics/dashboard',  fn() => view('staff.logistics.dashboard'))->name('staff.logistics.dashboard');
});
EOT;
    file_put_contents($webRoutePath, $webContent . $webAddition);
}

$apiRoutePath = __DIR__ . '/routes/api.php';
// Create api.php if it doesn't exist (Laravel 11 doesn't generate it by default unless `install:api` is used successfully)
if (!file_exists($apiRoutePath)) {
    $apiContent = "<?php\n\nuse Illuminate\Http\Request;\nuse Illuminate\Support\Facades\Route;\n";
    file_put_contents($apiRoutePath, $apiContent);
}
$apiContent = file_get_contents($apiRoutePath);
if (strpos($apiContent, 'ApiAuthController') === false) {
    $apiAddition = <<<'EOT'

use App\Http\Controllers\Api\AuthController as ApiAuthController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [ApiAuthController::class, 'register']);
    Route::post('/login',    [ApiAuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout',        [ApiAuthController::class, 'logout']);
    Route::get('/me',             [ApiAuthController::class, 'me']);
    Route::post('/refresh-token', [ApiAuthController::class, 'refreshToken']);
});
EOT;
    file_put_contents($apiRoutePath, $apiContent . $apiAddition);
}

echo "Auth setup complete!";
