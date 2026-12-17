<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Model User adalah model bawaan Laravel untuk tabel 'users' (nama tabelnya
// tidak ditulis karena sudah sesuai tebakan Eloquent). Di SIPERI tabel ini
// dipakai untuk akun Admin (dibuat oleh DatabaseSeeder), terpisah dari akun
// Pelanggan dan MUA. Kelasnya extends Authenticatable agar bisa dipakai login.
// Atribut #[Fillable(...)] di bawah ini setara properti $fillable di model
// lain: hanya name, email, password yang boleh diisi massal.
#[Fillable(['name', 'email', 'password'])]
// Atribut #[Hidden(...)] setara properti $hidden: password dan remember_token
// disembunyikan saat model diubah jadi array/JSON.
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // Trait HasFactory: membuat data User dummy lewat factory (untuk testing/
    // seeding). Trait Notifiable: User bisa menerima notifikasi Laravel.
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // casts(): email_verified_at dibaca sebagai datetime, dan password
    // otomatis di-hash (cast 'hashed') sebelum disimpan ke database.
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
