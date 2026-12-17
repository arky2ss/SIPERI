<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'libur_mua': tanggal libur tiap MUA, supaya MUA
// tidak bisa dipesan pada tanggal tersebut. Satu MUA bisa punya banyak baris.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // mua_id foreign key ke tabel mua dengan cascadeOnDelete: jika akun
        // MUA dihapus, semua data liburnya ikut terhapus. tanggal_libur
        // bertipe date; alasan string nullable (boleh tidak diisi).
        Schema::create('libur_mua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            $table->date('tanggal_libur');
            $table->string('alasan')->nullable();
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'libur_mua'.
    public function down(): void
    {
        Schema::dropIfExists('libur_mua');
    }
};
