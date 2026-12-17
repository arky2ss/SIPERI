<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'paket' (paket layanan rias). Migration dijalankan
// dengan perintah: php artisan migrate — Laravel menjalankannya berurutan
// mengikuti nama file (awalan tanggal-jam), jadi urutan pembuatan tabel
// yang saling terhubung lewat foreign key bisa diatur dari nama file ini.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // Schema::create membuat tabel baru; isi closure-nya daftar kolom:
        // id() primary key auto-increment; string() teks pendek (varchar);
        // detail text() teks panjang dan nullable() artinya boleh kosong;
        // harga unsignedInteger() bilangan bulat tidak negatif (rupiah);
        // is_favorit boolean default false; status enum() hanya boleh bernilai
        // 'Aktif' atau 'Nonaktif' dengan default 'Aktif'; timestamps() membuat
        // kolom created_at dan updated_at yang diisi otomatis oleh Laravel.
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->string('deskripsi');
            $table->text('detail')->nullable();
            $table->unsignedInteger('harga');
            $table->boolean('is_favorit')->default(false);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    // down() kebalikan up(), dijalankan saat rollback (php artisan migrate:rollback):
    // menghapus tabel 'paket'. dropIfExists aman walau tabelnya sudah tidak ada.
    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
