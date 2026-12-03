<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mua extends Model
{
    protected $table = 'mua';

    protected $fillable = [
        'foto',
        'nama_mua',
        'email',
        'password',
        'spesialisasi',
        'pengalaman',
        'kontak',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'mua_id');
    }

    public function liburMuas(): HasMany
    {
        return $this->hasMany(LiburMua::class, 'mua_id');
    }
}
