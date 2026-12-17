<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model PortofolioMua mewakili tabel 'portofolio_mua': foto-foto hasil karya
// milik masing-masing MUA. Beda dengan Galeri (foto umum tanpa pemilik) dan
// beda dengan kolom teks 'portofolio' di tabel mua (deskripsi tertulis).
class PortofolioMua extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'portofolio_mua';

    // Kolom yang boleh diisi massal: 'mua_id' pemilik foto, 'foto' path/nama
    // file foto karya, 'keterangan' teks pendamping foto (boleh kosong).
    protected $fillable = [
        'mua_id',
        'foto',
        'keterangan',
    ];

    // Relasi belongsTo: satu foto portofolio milik satu MUA (kolom mua_id).
    // Kebalikannya di model Mua: satu MUA hasMany (punya banyak) PortofolioMua.
    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
