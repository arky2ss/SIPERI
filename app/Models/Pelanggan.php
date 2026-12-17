<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Pelanggan mewakili tabel 'pelanggan': akun role Pelanggan yang
// mendaftar (register) dan login sendiri untuk memesan jasa rias.
// Akunnya terpisah dari Admin (tabel users) dan MUA (tabel mua).
class Pelanggan extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'pelanggan';

    // Kolom yang boleh diisi massal, yaitu data yang diisi pelanggan saat
    // register: nama lengkap, email, nomor HP, dan password.
    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_hp',
        'password',
    ];

    // $hidden: password disembunyikan saat model diubah jadi array/JSON,
    // supaya hash password tidak ikut terkirim ke tampilan/API.
    protected $hidden = [
        'password',
    ];

    // Cast 'hashed' inilah yang meng-hash password pelanggan: saat register,
    // password teks biasa yang masuk otomatis di-hash Laravel sebelum
    // disimpan ke database (Controller tidak memanggil Hash::make() manual).
    // Saat login, password yang diketik dicocokkan terhadap hash tersimpan.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi hasMany: satu pelanggan bisa membuat banyak pesanan.
    // Contoh pakai: $pelanggan->pesanans mengambil riwayat pesanan pelanggan
    // yang sedang login, tanpa perlu menulis query join manual.
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id');
    }
}
