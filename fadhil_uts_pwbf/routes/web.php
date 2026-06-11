<?php

use Illuminate\Support\Facades\Route;

// Halaman awal dengan tombol login/register
Route::get('/', function () {
    return view('welcome');
});

// Dashboard umum (sebelum login)
Route::get('/dashboard', function () {
    return view('dashboard');
});

// Redirect agar /login dan /register langsung ke Filament bawaan
Route::get('/login', fn() => redirect('/admin/login'));
Route::get('/register', fn() => redirect('/admin/register'));

