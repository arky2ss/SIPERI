<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration mengubah tabel 'mua' yang sudah ada: menambah kolom portofolio
// berisi teks deskripsi karya/pengalaman MUA. Foto-foto portofolionya sendiri
// disimpan terpisah di tabel portofolio_mua (migration berikutnya).
return new class extends Migration
{
    // up() dijalankan saat migrate: menambah kolom ke tabel yang sudah ada.
    public function up(): void
    {
        // Schema::table mengubah tabel yang sudah ada. Kolom portofolio
        // bertipe text (teks panjang), nullable karena MUA boleh belum
        // mengisinya; after('pengalaman') menaruhnya sesudah kolom pengalaman.
        Schema::table('mua', function (Blueprint $table) {
            $table->text('portofolio')->nullable()->after('pengalaman');
        });
    }

    // down() untuk rollback: hanya menghapus kolom portofolio dari tabel mua.
    public function down(): void
    {
        Schema::table('mua', function (Blueprint $table) {
            $table->dropColumn('portofolio');
        });
    }
};
