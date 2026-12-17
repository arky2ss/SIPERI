<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortofolioMua extends Model
{
    protected $table = 'portofolio_mua';

    protected $fillable = [
        'mua_id',
        'foto',
        'keterangan',
    ];

    public function mua(): BelongsTo
    {
        return $this->belongsTo(Mua::class, 'mua_id');
    }
}
