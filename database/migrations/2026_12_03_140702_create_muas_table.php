<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'mua': akun + profil Make-Up Artist (role MUA).
// Dijalankan lewat php artisan migrate, sebelum tabel pesanan dibuat karena
// pesanan nanti menunjuk ke tabel ini lewat foreign key mua_id.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // Kolom-kolomnya: foto nullable (boleh belum punya foto profil);
        // email unique() artinya tidak boleh ada dua MUA dengan email sama,
        // karena email dipakai untuk login; password string menyimpan hasil
        // hash password, bukan teks aslinya; kontak string(20) disimpan sebagai
        // teks agar angka 0 di depan nomor HP tidak hilang; status enum hanya
        // 'Tersedia' atau 'Libur' (default 'Tersedia'). Kolom portofolio belum
        // ada di sini, ditambahkan migration terpisah tanggal 2026-12-11.
        Schema::create('mua', function (Blueprint $table) {
            $table->id();
            $table->string('foto')->nullable();
            $table->string('nama_mua');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('spesialisasi');
            $table->string('pengalaman');
            $table->string('kontak', 20);
            $table->enum('status', ['Tersedia', 'Libur'])->default('Tersedia');
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'mua' (dropIfExists aman walau
    // tabelnya sudah tidak ada).
    public function down(): void
    {
        Schema::dropIfExists('mua');
    }
};
