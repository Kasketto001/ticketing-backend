<?php

use App\Http\Controllers\Admin\AdminAuthController;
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

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

Route::middleware(['auth', 'is_admin'])->group(function() {
    Route::get('/admin', [AdminAuthController::class, 'index'])->name('admin.dashboard');
    // Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/', function () {
    return view('welcome');
});
