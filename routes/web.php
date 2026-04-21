<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Auth;

>>>>>>> 7e61d62 ( integración de Laravel Socialite con Google)

Route::get('/', function () { return view('index'); })->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/auth/redirect', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/auth/callback', function () {
    $googleUser = Socialite::driver('google')->user();


    $user = \App\Models\User::updateOrCreate([
        'email' => $googleUser->email,
    ], [
        'name' => $googleUser->name,
        'google_id' => $googleUser->id,
        'password' => null,
    ]);

    Auth::login($user);

    return redirect('/dashboard');
});

>>>>>>> 7e61d62 ( integración de Laravel Socialite con Google)
Route::get('/register', function(){
    return view('register');
})->name ('register');

Route::post('/register', [LoginController::class, 'register'])->name('register.post');
7e61d62 ( integración de Laravel Socialite con Google)
Route::get('/forgot-password', function () {
    return view('reset-password');
})->name('password.request');

Route::post('/forgot-password', [LoginController::class, 'updatePassword'])->name('password.update');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/test-config', function() {
    return dd(config('services.google'));
});
