<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Alur Pelanggan
|--------------------------------------------------------------------------
*/
// 1. Beranda & Pilih Paket
Route::get('/', function () {
    return view('pelanggan.beranda');
})->name('beranda');

Route::get('/beranda', function () {
    return view('pelanggan.beranda');
});

// 2. Pilih MUA
Route::get('/pilih-mua', function () {
    return view('pelanggan.pilih-mua');
})->name('pilih-mua');

// 3. Atur Jadwal
Route::get('/atur-jadwal', function () {
    return view('pelanggan.atur-jadwal');
})->name('atur-jadwal');

// 4. Konfirmasi & Bayar DP
Route::get('/bayar-dp', function () {
    return view('pelanggan.bayar-dp');
})->name('bayar_dp');

// 5. Pesanan Terkonfirmasi / Pesanan Saya
Route::get('/pesanan-saya', function () {
    return view('pelanggan.pesanan-saya');
})->name('pesanan_saya');

// 6. Pelunasan Pembayaran
Route::get('/pelunasan', function () {
    return view('pelanggan.pelunasan');
})->name('pelunasan');

/*
|--------------------------------------------------------------------------
| Autentikasi (User, Admin, MUA)
|--------------------------------------------------------------------------
*/
// Pelanggan (Login & Registrasi)
Route::get('/login-pelanggan', function () {
    return view('auth.login_pelanggan');
})->name('login_pelanggan');

Route::get('/register-pelanggan', function () {
    return view('auth.register_pelanggan');
})->name('register_pelanggan');

// Admin (Hanya Login)
Route::get('/login-admin', function () {
    return view('auth.login_admin');
})->name('login_admin');

Route::get('/login_admin', function () {
    return view('auth.login_admin');
});

Route::post('/login-admin', function () {
    // Aksi tombol MASUK Admin -> menuju Dashboard Admin
    return redirect()->route('admin_dashboard');
})->name('admin.login.submit');

Route::post('/login_admin', function () {
    return redirect()->route('admin_dashboard');
});

Route::get('/login', function () {
    return view('auth.login_admin');
})->name('login');

// MUA
Route::get('/login-mua', function () {
    return view('auth.login_mua');
})->name('login_mua');

Route::get('/register-mua', function () {
    return view('auth.register_mua');
})->name('register_mua');

/*
|--------------------------------------------------------------------------
| Alur Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin_dashboard');

/*
|--------------------------------------------------------------------------
| Alur MUA
|--------------------------------------------------------------------------
*/
Route::get('/mua/dashboard', function () {
    return view('mua.dashboard');
})->name('mua_dashboard');

Route::get('/navbar', function () {
    return view('layouts.navbar');
})->name('navbar');
