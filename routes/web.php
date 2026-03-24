<?php

use Illuminate\Support\Facades\Route;
use App\Modules\RBAC\Controllers\RoleController;
use App\Modules\RBAC\Controllers\UserController;

use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Modules\RBAC\Controllers\PermissionController;

// Protected Admin Routes (Requires Authentication + Dynamic Permission mapping via Role)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Roles & Permissions Management
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:role.manage')
        ->name('admin.roles.index');
        
    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:role.manage')
        ->name('admin.roles.store');
        
    Route::post('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
        ->middleware('permission:permission.manage')
        ->name('admin.roles.permissions.update');

    // Dynamic Permission Management
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('permission:permission.manage')
        ->name('admin.permissions.index');
        
    Route::post('/permissions', [PermissionController::class, 'store'])
        ->middleware('permission:permission.manage')
        ->name('admin.permissions.store');

    // Users & Roles Management
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:user.view')
        ->name('admin.users.index');
        
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:user.create')
        ->name('admin.users.store');
        
    Route::post('/users/{user}/roles', [UserController::class, 'assignRoles'])
        ->middleware('permission:role.manage')
        ->name('admin.users.roles.assign');
});
