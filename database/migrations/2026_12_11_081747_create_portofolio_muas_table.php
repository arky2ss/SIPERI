<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'portofolio_mua': foto-foto hasil karya tiap MUA.
// Dipisah jadi tabel sendiri karena satu MUA bisa punya banyak foto.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // mua_id foreign key ke tabel mua dengan cascadeOnDelete: jika akun
        // MUA dihapus, foto portofolionya ikut terhapus. foto string wajib
        // diisi (path/nama file foto); keterangan string(150) nullable.
        Schema::create('portofolio_mua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            $table->string('foto');
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'portofolio_mua'.
    public function down(): void
    {
        Schema::dropIfExists('portofolio_mua');
    }
};
