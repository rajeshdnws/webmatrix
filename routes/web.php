<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpeedController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\UserManagementController;

Route::get('/', [SpeedController::class, 'index']);
Route::post('/analyze', [SpeedController::class, 'analyze'])->name('analyze');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/leads', [LeadController::class, 'index'])->name('admin.leads');
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Profile routes
    Route::get('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/profile/password', [App\Http\Controllers\Admin\AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');

    // System settings routes
    Route::get('/settings', [SystemSettingsController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings', [SystemSettingsController::class, 'update'])->name('admin.settings.update');

    // Admin management routes
    Route::resource('admins', App\Http\Controllers\Admin\AdminManagementController::class, ['as' => 'admin']);
    Route::resource('users', App\Http\Controllers\Admin\UserManagementController::class, ['as' => 'admin']);
    Route::resource('pages', App\Http\Controllers\Admin\CmsPageController::class, ['as' => 'admin']);
});

Route::get('/page/{page:slug}', [App\Http\Controllers\PageController::class, 'show'])->name('page.show');

Route::get('/admin/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login']);
Route::post('/admin/logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('admin.logout');

require __DIR__.'/auth.php';
