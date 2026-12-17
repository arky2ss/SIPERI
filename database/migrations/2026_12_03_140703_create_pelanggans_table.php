<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'pelanggan': akun role Pelanggan yang register dan
// login untuk memesan. Dibuat sebelum tabel pesanan karena pesanan menunjuk
// ke tabel ini lewat foreign key pelanggan_id.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // email unique() agar satu email hanya untuk satu akun (dipakai login);
        // no_hp string(20) berupa teks supaya angka 0 di depan nomor tidak
        // hilang; password string menyimpan hash dari cast 'hashed' di model
        // Pelanggan, bukan password teks asli; timestamps() = created_at dan
        // updated_at yang diisi otomatis.
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('no_hp', 20);
            $table->string('password');
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'pelanggan'.
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
