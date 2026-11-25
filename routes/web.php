<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/login', fn () => view('login'))->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    return back()->withErrors([
        'email' => 'Las credenciales no son válidas.',
    ])->onlyInput('email');
});

Route::view('/register', 'register')->name('register');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('check.auth')->group(function () {
    Route::view('/panel', 'panel-usuario')->name('panel');

    Route::middleware('check.age')->group(function () {
        Route::view('/casino', 'casino')->name('casino');
    });

    Route::middleware('check.admin')->group(function () {
        Route::view('/admin', 'panel-admin')->name('admin');
    });
});
