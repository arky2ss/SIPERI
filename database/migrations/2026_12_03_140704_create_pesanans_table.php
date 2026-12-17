<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration membuat tabel 'pesanan': transaksi pemesanan jasa rias. File ini
// berurutan setelah migration paket, mua, dan pelanggan karena tabel pesanan
// menunjuk ke tiga tabel itu lewat foreign key.
return new class extends Migration
{
    // up() dijalankan saat migrate: membuat tabel beserta kolom-kolomnya.
    public function up(): void
    {
        // no_pesanan unique(): kode transaksi tidak boleh kembar. Tiga baris
        // foreignId(...)->constrained(...)->cascadeOnDelete() membuat foreign
        // key ke tabel pelanggan, paket, dan mua: nilai id-nya harus ada di
        // tabel tujuan, dan cascadeOnDelete berarti jika data induknya
        // dihapus (misalnya paket dihapus Admin), pesanan yang menunjuk ke
        // situ ikut terhapus otomatis oleh database.
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_pesanan')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            // tanggal_acara bertipe date; jam_sesi string(30) label sesi acara;
            // catatan text nullable karena pelanggan boleh tidak menulis catatan.
            $table->date('tanggal_acara');
            $table->string('jam_sesi', 30);
            $table->string('lokasi_acara');
            $table->text('catatan')->nullable();
            // Tiga kolom uang unsignedInteger (rupiah, tidak negatif): total
            // biaya, nominal DP yang dibayar di awal, dan sisa pelunasannya.
            $table->unsignedInteger('total_biaya');
            $table->unsignedInteger('nominal_dp');
            $table->unsignedInteger('sisa_pelunasan');
            // Bank pengirim dan bukti transfer DP/pelunasan semuanya nullable
            // karena diisi bertahap: saat pesanan baru dibuat kolom ini masih
            // kosong, baru terisi setelah pelanggan mengunggah bukti bayar.
            // Kolom bukti menyimpan path/nama file gambar bukti transfer.
            $table->string('bank_pengirim_dp')->nullable();
            $table->string('bukti_dp')->nullable();
            $table->string('bank_pengirim_pelunasan')->nullable();
            $table->string('bukti_pelunasan')->nullable();
            // status enum: hanya nilai di daftar ini yang diterima database.
            // Alurnya: menunggu_dp (baru pesan) -> menunggu_verifikasi_dp
            // (bukti DP diunggah) -> terkonfirmasi -> layanan_selesai ->
            // menunggu_verifikasi_pelunasan -> lunas; atau ditolak.
            // Default-nya menunggu_dp. Nilai 'dibatalkan' belum ada di sini;
            // status itu baru ditambahkan migration tanggal 2026-12-15.
            $table->enum('status', [
                'menunggu_dp',
                'menunggu_verifikasi_dp',
                'terkonfirmasi',
                'layanan_selesai',
                'menunggu_verifikasi_pelunasan',
                'lunas',
                'ditolak',
            ])->default('menunggu_dp');
            $table->timestamps();
        });
    }

    // down() untuk rollback: menghapus tabel 'pesanan'.
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
