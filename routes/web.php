<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::resource('departments',DepartmentController::class);

    Route::resource('roles',RoleController::class);

    Route::get('/permissions', [PermissionController::class, 'index'])
    ->name('permissions.index');

    Route::post('/permissions/update', [PermissionController::class, 'update'])
    ->name('permissions.update');

    Route::get('/permissions/create', [PermissionController::class, 'create'])
    ->name('permissions.create');

    Route::get('/permissions/{role}/edit', [PermissionController::class, 'edit'])
    ->name('permissions.edit');

    Route::post('/permissions/{role}', [PermissionController::class, 'destroy'])
    ->name('permissions.destroy');

    Route::resource('users', UserController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
