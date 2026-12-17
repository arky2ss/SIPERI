<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model LiburMua mewakili tabel 'libur_mua': tanggal-tanggal ketika seorang
// MUA libur sehingga tidak bisa dipilih/dipesan pelanggan pada tanggal itu.
// Satu MUA bisa punya banyak baris libur (lihat relasi mua() di bawah).
class LiburMua extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'libur_mua';

    // Kolom yang boleh diisi massal: 'mua_id' pemilik jadwal libur,
    // 'tanggal_libur' tanggalnya, 'alasan' keterangan libur (boleh kosong).
    protected $fillable = [
        'mua_id',
        'tanggal_libur',
        'alasan',
    ];

    // casts() mengubah tipe nilai kolom saat dibaca dari database:
    // 'tanggal_libur' dibaca sebagai objek tanggal (Carbon), bukan string,
    // sehingga mudah diformat dan dibandingkan dengan tanggal acara pesanan.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_libur' => 'date',
        ];
    }

    // Relasi belongsTo: satu data libur milik satu MUA (lewat kolom mua_id).
    // Kebalikannya ada di model Mua: satu MUA hasMany (punya banyak) LiburMua.
    // Contoh pakai: $libur->mua->nama_mua mengambil nama MUA pemilik libur ini.
    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
