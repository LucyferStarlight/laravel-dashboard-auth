<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PingController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

Route::get('/ping', [PingController::class, 'index']);



Route::post('/login', [LoginController::class, 'login'])
    ->withoutMiddleware(VerifyCsrfToken::class);

Route::post('/logout', [LoginController::class, 'logout'])
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

    Route::get('/dashboard', function () {
        return response()->file(public_path('index.html'));
    })->middleware('auth.session');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Backend activo'
    ]);
});

Route::get('/login', function () {
    return response()->file(public_path('login.html'));
});

