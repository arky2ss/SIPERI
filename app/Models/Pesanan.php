<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanan';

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

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
