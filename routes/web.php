<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MuaController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Alur Pelanggan
|--------------------------------------------------------------------------
*/
Route::get('/', [PelangganController::class, 'beranda'])->name('beranda');
Route::get('/beranda', [PelangganController::class, 'beranda']);

Route::get('/pilih-mua', [MuaController::class, 'pilihMua'])->name('pilih-mua');

Route::get('/atur-jadwal', [PesananController::class, 'aturJadwal'])->name('atur-jadwal');
Route::post('/atur-jadwal', [PesananController::class, 'simpanPesanan'])->name('pesanan.simpan');

Route::get('/bayar-dp', [PesananController::class, 'bayarDp'])->name('bayar_dp');
Route::post('/bayar-dp/{id}', [PesananController::class, 'simpanDp'])->name('pesanan.simpan_dp');

Route::get('/pesanan-saya', [PesananController::class, 'pesananSaya'])->name('pesanan_saya');

Route::get('/profil-pelanggan', [PelangganController::class, 'profil'])->name('profil_pelanggan');
Route::post('/profil-pelanggan', [PelangganController::class, 'updateProfil'])->name('pelanggan.profil.update');

Route::get('/pesanan/{id}/ubah-jadwal', [PesananController::class, 'formUbahJadwal'])->name('pesanan.ubah_jadwal');
Route::post('/pesanan/{id}/ubah-jadwal', [PesananController::class, 'simpanUbahJadwal'])->name('pesanan.simpan_ubah_jadwal');
Route::post('/pesanan/{id}/batal', [PesananController::class, 'batalkanPesanan'])->name('pesanan.batal');

Route::get('/pelunasan', [PesananController::class, 'pelunasan'])->name('pelunasan');
Route::post('/pelunasan/{id}', [PesananController::class, 'simpanPelunasan'])->name('pesanan.simpan_pelunasan');

/*
|--------------------------------------------------------------------------
| Autentikasi (Pelanggan, Admin, MUA)
|--------------------------------------------------------------------------
*/
Route::get('/login-pelanggan', [AuthController::class, 'formLoginPelanggan'])->name('login_pelanggan');
Route::post('/login-pelanggan', [AuthController::class, 'loginPelanggan'])->name('pelanggan.login.submit');

Route::get('/register-pelanggan', [AuthController::class, 'formRegisterPelanggan'])->name('register_pelanggan');
Route::post('/register-pelanggan', [AuthController::class, 'registerPelanggan'])->name('pelanggan.register.submit');

Route::get('/login-admin', [AuthController::class, 'formLoginAdmin'])->name('login_admin');
Route::get('/login_admin', [AuthController::class, 'formLoginAdmin']);
Route::post('/login-admin', [AuthController::class, 'loginAdmin'])->name('admin.login.submit');
Route::post('/login_admin', [AuthController::class, 'loginAdmin']);
Route::get('/login', [AuthController::class, 'formLoginAdmin'])->name('login');

Route::get('/login-mua', [AuthController::class, 'formLoginMua'])->name('login_mua');
Route::post('/login-mua', [AuthController::class, 'loginMua'])->name('mua.login.submit');
Route::get('/register-mua', [AuthController::class, 'formLoginMua'])->name('register_mua');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Alur Admin
|--------------------------------------------------------------------------
*/
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin_dashboard');
Route::post('/admin/pesanan/{id}/konfirmasi', [AdminController::class, 'konfirmasiPembayaran'])->name('admin.pesanan.konfirmasi');
Route::post('/admin/pesanan/{id}/tolak', [AdminController::class, 'tolakPembayaran'])->name('admin.pesanan.tolak');

// Kelola Paket (Admin)
Route::post('/admin/paket', [PaketController::class, 'simpan'])->name('paket.simpan');
Route::post('/admin/paket/{id}/update', [PaketController::class, 'update'])->name('paket.update');
Route::get('/admin/paket/{id}/hapus', [PaketController::class, 'hapus'])->name('paket.hapus');

// Kelola MUA (Admin)
Route::post('/admin/mua', [MuaController::class, 'simpan'])->name('mua.simpan');
Route::post('/admin/mua/{id}/update', [MuaController::class, 'update'])->name('mua.update');
Route::get('/admin/mua/{id}/hapus', [MuaController::class, 'hapus'])->name('mua.hapus');

// Kelola Galeri Beranda (Admin)
Route::post('/admin/galeri', [AdminController::class, 'simpanGaleri'])->name('admin.galeri.simpan');
Route::get('/admin/galeri/{id}/hapus', [AdminController::class, 'hapusGaleri'])->name('admin.galeri.hapus');

/*
|--------------------------------------------------------------------------
| Alur MUA
|--------------------------------------------------------------------------
*/
Route::get('/mua/dashboard', [MuaController::class, 'dashboard'])->name('mua_dashboard');
Route::post('/mua/profil', [MuaController::class, 'updateProfil'])->name('mua.profil.update');
Route::post('/mua/profil/hapus-foto', [MuaController::class, 'hapusFotoProfil'])->name('mua.profil.hapus_foto');
Route::post('/mua/portofolio', [MuaController::class, 'simpanPortofolio'])->name('mua.portofolio.simpan');
Route::get('/mua/portofolio/{id}/hapus', [MuaController::class, 'hapusPortofolio'])->name('mua.portofolio.hapus');
Route::post('/mua/libur', [MuaController::class, 'simpanLibur'])->name('mua.libur.simpan');
Route::get('/mua/libur/{id}/hapus', [MuaController::class, 'hapusLibur'])->name('mua.libur.hapus');
Route::post('/mua/pesanan/{id}/selesai', [MuaController::class, 'selesaiLayanan'])->name('mua.pesanan.selesai');

Route::get('/navbar', function () {
    return view('layouts.navbar');
})->name('navbar');

Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $fullPath = $baseDir ? realpath($baseDir.DIRECTORY_SEPARATOR.$path) : false;

    abort_unless(
        $baseDir && $fullPath && str_starts_with($fullPath, $baseDir.DIRECTORY_SEPARATOR) && is_file($fullPath),
        404
    );

    return response()->file($fullPath);
})->where('path', '.*');
