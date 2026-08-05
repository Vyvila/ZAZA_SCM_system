<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Test routes for CheckRole middleware
    Route::get('/admin/test', function () {
        return 'Admin Access Granted!';
    })->middleware('role:Admin');

    Route::get('/warehouse/test', function () {
        return 'Warehouse Access Granted!';
    })->middleware('role:Warehouse Staff');
});
