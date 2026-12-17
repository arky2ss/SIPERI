<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'galeri': foto hasil rias umum untuk ditampilkan
// ke pengunjung. Tabel ini tidak punya foreign key karena foto galeri bukan
// milik MUA tertentu (beda dengan portofolio_mua).
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // foto string wajib diisi (path/nama file foto); keterangan
        // string(150) nullable, teks pendamping foto boleh kosong.
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('foto');
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'galeri'.
    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
