<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Mua mewakili tabel 'mua': akun sekaligus profil Make-Up Artist
// (role MUA). MUA login dengan email + password dari tabel ini, terpisah
// dari akun Admin (tabel users) dan akun Pelanggan (tabel pelanggan).
class Mua extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'mua';

    // Kolom yang boleh diisi massal: foto profil, nama, email + password
    // untuk login, spesialisasi, pengalaman, kontak, dan status ketersediaan.
    // 'portofolio' di sini berupa teks deskripsi (kolomnya ditambahkan
    // migration terpisah); foto-foto portofolio ada di tabel portofolio_mua.
    protected $fillable = [
        'foto',
        'nama_mua',
        'email',
        'password',
        'spesialisasi',
        'pengalaman',
        'portofolio',
        'kontak',
        'status',
    ];

    // $hidden = kolom yang disembunyikan saat model diubah jadi array/JSON,
    // supaya password (hash-nya) tidak ikut terkirim ke tampilan/API.
    protected $hidden = [
        'password',
    ];

    // Cast 'hashed': password yang diisi sebagai teks biasa otomatis di-hash
    // oleh Laravel sebelum disimpan, jadi tidak perlu Hash::make() manual
    // dan teks password asli tidak pernah tersimpan di database.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi hasMany: satu MUA bisa menangani banyak pesanan.
    // Contoh pakai: $mua->pesanans mengambil semua pesanan untuk MUA ini.
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'mua_id');
    }

    // Satu MUA bisa punya banyak tanggal libur di tabel libur_mua.
    public function liburMuas(): HasMany
    {
        return $this->hasMany(LiburMua::class, 'mua_id');
    }

    // Satu MUA bisa punya banyak foto portofolio di tabel portofolio_mua.
    public function portofolios(): HasMany
    {
        return $this->hasMany(PortofolioMua::class, 'mua_id');
    }
}
