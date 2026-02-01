<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route alias pour compatibilité (utilisée par route('login') dans les vues)
Route::get('/login', function () {
    return redirect('/api/v1/auth/login');
})->name('login');
