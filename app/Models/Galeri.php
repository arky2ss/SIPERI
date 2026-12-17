<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model Galeri mewakili tabel 'galeri': foto-foto hasil rias umum yang
// ditampilkan ke pengunjung (misalnya di beranda). Model ini tidak punya
// relasi ke model lain karena fotonya bukan milik MUA tertentu.
class Galeri extends Model
{
    // Nama tabel ditulis eksplisit karena bentuknya tunggal ('galeri');
    // tanpa ini Eloquent menebak nama jamak bahasa Inggris ('galeris').
    protected $table = 'galeri';

    // $fillable = daftar kolom yang boleh diisi massal lewat create()/update()
    // dari array. 'foto' menyimpan path/nama file foto, 'keterangan' teks
    // pendamping foto. Kolom di luar daftar ini ditolak saat pengisian massal.
    protected $fillable = [
        'foto',
        'keterangan',
    ];
}
