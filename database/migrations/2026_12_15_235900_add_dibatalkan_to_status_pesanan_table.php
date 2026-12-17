<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

    public function down(): void
    {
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
