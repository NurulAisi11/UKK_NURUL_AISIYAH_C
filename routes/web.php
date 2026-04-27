<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\User; 

Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginProses']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/register', [App\Http\Controllers\AuthController::class, 'registerProses']);

Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/');
    }

    return view('dashboard');
});

Route::get('/cek', function () {
    $user = User::all();

    dd($user);
});