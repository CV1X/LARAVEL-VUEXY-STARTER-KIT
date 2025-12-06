<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

$controller_path = 'App\Http\Controllers';

// Main Page Route
Route::get('/', $controller_path . '\pages\HomePage@index')->name('pages-home');
Route::get('/page-2', $controller_path . '\pages\Page2@index')->name('pages-page-2');

// pages
Route::get('/pages/misc-error', $controller_path . '\pages\MiscError@index')->name('pages-misc-error');

// authentication
// Route::get('/auth/login-basic', $controller_path . '\authentications\LoginBasic@index')->name('auth-login-basic');
// Route::get('/auth/register-basic', $controller_path . '\authentications\RegisterBasic@index')->name('auth-register-basic');

// Authentication
Route::get('/auth/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/auth/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/auth/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Password Reset
Route::get('/auth/forgot-password', [App\Http\Controllers\AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/auth/forgot-password', [App\Http\Controllers\AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/auth/reset-password/{token}', [App\Http\Controllers\AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/auth/reset-password', [App\Http\Controllers\AuthController::class, 'reset'])->name('password.update');

// User Management
Route::get('/app/user/list', [App\Http\Controllers\users\UsersController::class, 'index'])->name('app-user-list');
Route::get('/app/user/list-data', [App\Http\Controllers\users\UsersController::class, 'list'])->name('app-user-list-data');
Route::post('/app/user/store', [App\Http\Controllers\users\UsersController::class, 'store'])->name('app-user-store');
Route::get('/app/user/edit/{id}', [App\Http\Controllers\users\UsersController::class, 'edit'])->name('app-user-edit');
Route::post('/app/user/update-permissions/{id}', [App\Http\Controllers\users\UsersController::class, 'updatePermissions'])->name('app-user-update-permissions');
Route::post('/app/user/update-profile/{id}', [App\Http\Controllers\users\UsersController::class, 'updateProfile'])->name('app-user-update-profile');
Route::post('/app/user/update-password/{id}', [App\Http\Controllers\users\UsersController::class, 'updatePassword'])->name('app-user-update-password');
Route::delete('/app/user/delete/{id}', [App\Http\Controllers\users\UsersController::class, 'destroy'])->name('app-user-delete');

// Role Management
Route::get('/app/access-roles', [App\Http\Controllers\users\RolesController::class, 'index'])->name('app-access-roles');
Route::post('/app/access-roles/store', [App\Http\Controllers\users\RolesController::class, 'store'])->name('app-access-roles-store');
Route::post('/app/access-roles/update/{id}', [App\Http\Controllers\users\RolesController::class, 'update'])->name('app-access-roles-update');
Route::delete('/app/access-roles/delete/{id}', [App\Http\Controllers\users\RolesController::class, 'destroy'])->name('app-access-roles-delete');
Route::get('/app/access-roles/{id}', [App\Http\Controllers\users\RolesController::class, 'getRole'])->name('app-access-roles-get');


// Warehouse Management
Route::get('/app/warehouse', [App\Http\Controllers\WarehouseController::class, 'index'])->name('app-warehouse-list');
Route::get('/app/warehouse/list', [App\Http\Controllers\WarehouseController::class, 'list'])->name('app-warehouse-list-data');
Route::post('/app/warehouse/store', [App\Http\Controllers\WarehouseController::class, 'store'])->name('app-warehouse-store');
Route::post('/app/warehouse/update/{id}', [App\Http\Controllers\WarehouseController::class, 'update'])->name('app-warehouse-update');
Route::delete('/app/warehouse/delete/{id}', [App\Http\Controllers\WarehouseController::class, 'destroy'])->name('app-warehouse-delete');
Route::get('/app/warehouse/get-users', [App\Http\Controllers\WarehouseController::class, 'getUsers'])->name('app-warehouse-get-users');
Route::get('/app/warehouse/switch/{id}', [App\Http\Controllers\WarehouseController::class, 'switchWarehouse'])->name('app-warehouse-switch');
Route::delete('/app/warehouse/delete/{id}', [App\Http\Controllers\WarehouseController::class, 'destroy'])->name('app-warehouse-delete');
Route::get('/app/warehouse/get-users', [App\Http\Controllers\WarehouseController::class, 'getUsers'])->name('app-warehouse-get-users');
