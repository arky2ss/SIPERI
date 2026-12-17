<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration mengubah tabel 'pesanan' yang sudah ada: menambah kolom
// alasan_penolakan, tempat Admin/MUA menulis sebab pesanan ditolak agar
// bisa dibaca pelanggan. Ini contoh migration penambah kolom, bukan pembuat
// tabel baru, jadi tabel pesanan lama tidak perlu dibuat ulang.
return new class extends Migration
{
    // up() dijalankan saat migrate: menambah kolom ke tabel yang sudah ada.
    public function up(): void
    {
        // Schema::table (bukan ::create) artinya mengubah tabel yang sudah ada.
        // Kolom alasan_penolakan bertipe text, nullable karena hanya terisi
        // pada pesanan berstatus ditolak; after('status') menaruh posisinya
        // tepat sesudah kolom status (berlaku di MySQL).
        Schema::table('pesanan', function (Blueprint $table) {
            $table->text('alasan_penolakan')->nullable()->after('status');
        });
    }

    // down() untuk rollback: hanya menghapus kolom alasan_penolakan;
    // tabel pesanan dan data lainnya tetap ada.
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn('alasan_penolakan');
        });
    }
};
