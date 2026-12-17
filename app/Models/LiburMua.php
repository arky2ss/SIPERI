<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiburMua extends Model
{
    protected $table = 'libur_mua';

    protected $fillable = [
        'mua_id',
        'tanggal_libur',
        'alasan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_libur' => 'date',
        ];
    }

    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
