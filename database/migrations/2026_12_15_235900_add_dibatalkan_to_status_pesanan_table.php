<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Migration mengubah kolom enum status pada tabel 'pesanan': menambah nilai
// 'dibatalkan' (ditambahkan 15 Desember 2026). Dengan nilai ini pelanggan
// bisa membatalkan pesanannya; pembatalan hanya mengubah status menjadi
// 'dibatalkan', baris pesanannya tidak dihapus sehingga riwayat tetap ada.
return new class extends Migration
{
    // up() memperlebar enum status dengan nilai 'dibatalkan'. Caranya dibedakan
    // per jenis database: di MySQL memakai perintah ALTER TABLE mentah lewat
    // DB::statement karena mengubah enum MySQL tidak cukup dengan Schema biasa;
    // di database lain (misalnya SQLite) memakai Schema::table dengan
    // ->change() untuk mendefinisikan ulang kolom status beserta nilai barunya.
    /**
     * Tambahkan status 'dibatalkan' agar pelanggan bisa membatalkan pesanan.
     * Tanpa ini, tombol Batalkan gagal karena enum status di database
     * belum mengenal nilai 'dibatalkan'.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanan MODIFY status ENUM('menunggu_dp','menunggu_verifikasi_dp','terkonfirmasi','layanan_selesai','menunggu_verifikasi_pelunasan','lunas','ditolak','dibatalkan') NOT NULL DEFAULT 'menunggu_dp'");
        } else {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->enum('status', [
                    'menunggu_dp',
                    'menunggu_verifikasi_dp',
                    'terkonfirmasi',
                    'layanan_selesai',
                    'menunggu_verifikasi_pelunasan',
                    'lunas',
                    'ditolak',
                    'dibatalkan',
                ])->default('menunggu_dp')->change();
            });
        }
    }

    // down() untuk rollback: mengembalikan enum status seperti semula,
    // tanpa nilai 'dibatalkan'.
    public function down(): void
    {
        // Sebelum 'dibatalkan' dihapus dari enum, pesanan yang sedang berstatus
        // itu diubah dulu menjadi 'ditolak', supaya tidak ada data yang
        // melanggar daftar nilai enum lama dan rollback tidak error.
        DB::table('pesanan')->where('status', 'dibatalkan')->update(['status' => 'ditolak']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pesanan MODIFY status ENUM('menunggu_dp','menunggu_verifikasi_dp','terkonfirmasi','layanan_selesai','menunggu_verifikasi_pelunasan','lunas','ditolak') NOT NULL DEFAULT 'menunggu_dp'");
        } else {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->enum('status', [
                    'menunggu_dp',
                    'menunggu_verifikasi_dp',
                    'terkonfirmasi',
                    'layanan_selesai',
                    'menunggu_verifikasi_pelunasan',
                    'lunas',
                    'ditolak',
                ])->default('menunggu_dp')->change();
            });
        }
    }
};
