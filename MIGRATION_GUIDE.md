# AI System Instruction: Project Setup & Migration Guide

**Role:** Senior Fullstack Developer (Laravel 12, MySQL, Vuexy Theme)
**Objective:** Replicate the custom Authentication and User Management system in a fresh Laravel starter kit.
**Context:** The project is an Ecommerce Fulfillment application. The default Laravel/Jetstream authentication has been replaced with a custom implementation mapping to a legacy/custom database schema.

---

## 1. System Architecture & Configuration

### 1.1 Database Schema (Critical)
**Instruction:** Execute the following SQL to create the `users` table. Do NOT use standard Laravel migrations for the `users` table structure.

```sql
CREATE TABLE `users` (
	`id_user` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`user_name` VARCHAR(55) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`user_email` VARCHAR(55) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`user_password` VARCHAR(255) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`user_role` INT(11) NULL DEFAULT NULL,
	`user_id_warehouse` INT(11) NULL DEFAULT NULL,
	`user_created_by` INT(11) NULL DEFAULT NULL,
	`user_created_at` DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (`id_user`) USING BTREE,
	UNIQUE INDEX `users_email_unique` (`user_email`) USING BTREE
)
COLLATE='utf8mb4_unicode_ci'
ENGINE=InnoDB;
```

### 1.2 Model Configuration
**File:** `app/Models/User.php`
**Instruction:** Replace the default User model content entirely to map to the custom schema.

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Custom Table Mapping
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    // Custom Timestamps
    const CREATED_AT = 'user_created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_name',
        'user_email',
        'user_password',
        'user_role',
        'user_id_warehouse',
        'user_created_by',
    ];

    protected $hidden = [
        'user_password',
        'remember_token',
    ];

    // Auth Overrides
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    public function getEmailForPasswordReset()
    {
        return $this->user_email;
    }
}
```

### 1.3 Admin Seeder
**File:** `database/seeders/AdminUserSeeder.php`
**Instruction:** Create this seeder to initialize the admin account.

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('user_email', 'admin@test.ro')->exists()) {
            User::create([
                'user_name' => 'Admin',
                'user_email' => 'admin@test.ro',
                'user_password' => Hash::make('admin@test.ro'),
            ]);
            $this->command->info('User admin@test.ro created successfully.');
        }
    }
}
```

---

## 2. Authentication Implementation

### 2.1 Auth Controller
**File:** `app/Http/Controllers/AuthController.php`
**Instruction:** Create this controller to handle custom login logic.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-basic', ['pageConfigs' => $pageConfigs]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'user_email' => ['required', 'email'],
            'user_password' => ['required'],
        ]);

        // Map input fields to database columns
        $credentials = [
            'user_email' => $request->user_email,
            'password' => $request->user_password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'user_email' => 'The provided credentials do not match our records.',
        ])->onlyInput('user_email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/auth/login');
    }
    
    // Implement Password Reset methods (showLinkRequestForm, sendResetLinkEmail, showResetForm, reset) using standard Laravel Password facade but mapping to 'user_email'
}
```

### 2.2 Helper Function
**File:** `app/Helpers/Helpers.php`
**Instruction:** Add the `isAuth` static method.

```php
public static function isAuth()
{
    if (!\Illuminate\Support\Facades\Auth::check()) {
        header("Location: " . url('/auth/login'));
        exit();
    }
    return true;
}
```

### 2.3 Routes
**File:** `routes/web.php`
**Instruction:** Register these specific routes.

```php
// Authentication
Route::get('/auth/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/auth/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/auth/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Password Reset
Route::get('/auth/forgot-password', [App\Http\Controllers\AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/auth/forgot-password', [App\Http\Controllers\AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/auth/reset-password/{token}', [App\Http\Controllers\AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/auth/reset-password', [App\Http\Controllers\AuthController::class, 'reset'])->name('password.update');
```

---

## 3. User Management Module

### 3.1 Controller
**File:** `app/Http/Controllers/users/UsersController.php`
**Instruction:** Implement CRUD operations returning JSON for the frontend.

```php
<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
  public function index() {
    return view('content.users.index');
  }

  public function list() {
    $users = User::all();
    $data = [];
    foreach ($users as $user) {
      $data[] = [
        'id' => $user->id_user,
        'full_name' => $user->user_name,
        'email' => $user->user_email,
        'role' => $this->getRoleName($user->user_role),
        'current_plan' => 'Basic', // Placeholder
        'billing' => 'Auto Debit', // Placeholder
        'status' => 2, // Active
        'avatar' => '',
      ];
    }
    return response()->json(['data' => $data]);
  }

  public function store(Request $request) {
    // Validation logic here
    $user = User::create([
      'user_name' => $request->userFullname,
      'user_email' => $request->userEmail,
      'user_password' => Hash::make('password'), // Default password
      'user_role' => 5, // Default role
      'user_created_at' => now(),
    ]);
    return response()->json(['message' => 'User created successfully']);
  }

  public function destroy($id) {
    $user = User::find($id);
    if ($user) $user->delete();
    return response()->json(['message' => 'User deleted']);
  }
  
  // Helper methods: getRoleName, getRoleId
}
```

### 3.2 Frontend Assets
**File:** `resources/views/content/users/index.blade.php`
**Instruction:** Clone `app-user-list.blade.php` and change the script reference to `@section('page-script') <script src="{{asset('assets/js/user-management.js')}}"></script> @endsection`.

**File:** `public/assets/js/user-management.js`
**Instruction:** Clone `app-user-list.js` and modify:
1.  `ajax` URL to `baseUrl + 'app/user/list-data'`.
2.  Add AJAX handler for form submission to `/app/user/store`.
3.  Add AJAX handler for delete action to `/app/user/delete/{id}`.

### 3.3 Routes
**File:** `routes/web.php`
**Instruction:** Register User Management routes.

```php
Route::get('/app/user/list', [App\Http\Controllers\users\UsersController::class, 'index'])->name('app-user-list');
Route::get('/app/user/list-data', [App\Http\Controllers\users\UsersController::class, 'list'])->name('app-user-list-data');
Route::post('/app/user/store', [App\Http\Controllers\users\UsersController::class, 'store'])->name('app-user-store');
Route::delete('/app/user/delete/{id}', [App\Http\Controllers\users\UsersController::class, 'destroy'])->name('app-user-delete');
```

---

## 4. Cleanup & Optimization
**Instruction:** Perform the following cleanup tasks in the starter kit.
1.  **Navbar:** Edit `resources/views/layouts/sections/navbar/navbar.blade.php`. Remove all `Laravel\Jetstream` checks. Replace `Auth::user()->name` with `Auth::user()->user_name`.
2.  **Views:** Ensure all Auth views (`auth-login-basic`, etc.) use `name="user_email"` and `name="user_password"` in their forms.