<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes (customer menu, no authentication)
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/menu');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

/*
|--------------------------------------------------------------------------
| Admin authentication
|--------------------------------------------------------------------------
| The GET login route is named "login" so the "auth" middleware can
| redirect guests to it automatically.
*/

Route::get('/admin/login', [AuthController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.store');

/*
|--------------------------------------------------------------------------
| Admin area (authentication required)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('menus', AdminMenuController::class);

    Route::patch('/menus/{menu}/availability', [AdminMenuController::class, 'updateAvailability'])
        ->name('menus.availability');

    Route::get('/qr-code', [QrCodeController::class, 'index'])->name('qrcode.index');
    Route::get('/qr-code/download', [QrCodeController::class, 'download'])->name('qrcode.download');
});
