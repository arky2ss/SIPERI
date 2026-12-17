<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model Paket mewakili tabel 'paket': paket layanan rias yang ditawarkan
// dan dipilih pelanggan saat memesan (nama, deskripsi, detail, harga).
class Paket extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'paket';

    // Kolom yang boleh diisi massal. 'is_favorit' penanda paket unggulan,
    // 'status' bernilai 'Aktif'/'Nonaktif' (paket nonaktif tidak ditawarkan).
    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'detail',
        'harga',
        'is_favorit',
        'status',
    ];

    // casts(): 'harga' dibaca sebagai integer (rupiah, tanpa desimal) dan
    // 'is_favorit' sebagai boolean true/false, bukan angka 1/0 dari database.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_favorit' => 'boolean',
        ];
    }

    // Relasi hasMany: satu paket bisa dipakai oleh banyak pesanan.
    // Contoh pakai: $paket->pesanans mengambil semua pesanan paket ini.
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'paket_id');
    }
}
