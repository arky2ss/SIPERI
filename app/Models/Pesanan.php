<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model Pesanan mewakili tabel 'pesanan': inti transaksi SIPERI. Satu baris
// pesanan menghubungkan satu pelanggan, satu paket, dan satu MUA pada
// tanggal + jam sesi acara tertentu, lengkap dengan pembayaran DP dan
// pelunasannya. Membatalkan pesanan hanya mengubah kolom status menjadi
// 'dibatalkan', datanya tidak dihapus (tetap ada sebagai riwayat).
class Pesanan extends Model
{
    // Nama tabel eksplisit bentuk tunggal, bukan tebakan jamak Eloquent.
    protected $table = 'pesanan';

    // Kolom yang boleh diisi massal, dikelompokkan: nomor pesanan dan tiga
    // foreign key (pelanggan_id, paket_id, mua_id); jadwal acara (tanggal,
    // jam sesi, lokasi, catatan); uang (total_biaya, nominal_dp,
    // sisa_pelunasan); bukti pembayaran DP & pelunasan (bank pengirim dan
    // path file bukti); terakhir status pesanan dan alasan_penolakan.
    protected $fillable = [
        'no_pesanan',
        'pelanggan_id',
        'paket_id',
        'mua_id',
        'tanggal_acara',
        'jam_sesi',
        'lokasi_acara',
        'catatan',
        'total_biaya',
        'nominal_dp',
        'sisa_pelunasan',
        'bank_pengirim_dp',
        'bukti_dp',
        'bank_pengirim_pelunasan',
        'bukti_pelunasan',
        'status',
        'alasan_penolakan',
    ];

    // casts(): tanggal_acara dibaca sebagai objek tanggal (Carbon) agar
    // mudah diformat/dibandingkan; tiga kolom uang dibaca sebagai integer
    // rupiah tanpa desimal.
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'total_biaya' => 'integer',
            'nominal_dp' => 'integer',
            'sisa_pelunasan' => 'integer',
        ];
    }

    // Relasi belongsTo: satu pesanan milik satu pelanggan (kolom pelanggan_id).
    // Kebalikannya di model Pelanggan: satu pelanggan hasMany pesanan.
    // Contoh pakai: $pesanan->pelanggan->nama_lengkap.
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    // Satu pesanan memakai satu paket (kolom paket_id); kebalikannya,
    // satu paket hasMany pesanan di model Paket. Contoh: $pesanan->paket->harga.
    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    // Satu pesanan ditangani satu MUA (kolom mua_id); kebalikannya,
    // satu MUA hasMany pesanan di model Mua. Contoh: $pesanan->mua->nama_mua.
    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
