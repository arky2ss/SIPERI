<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('no_pesanan')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            $table->date('tanggal_acara');
            $table->string('jam_sesi', 30);
            $table->string('lokasi_acara');
            $table->text('catatan')->nullable();
            $table->unsignedInteger('total_biaya');
            $table->unsignedInteger('nominal_dp');
            $table->unsignedInteger('sisa_pelunasan');
            $table->string('bank_pengirim_dp')->nullable();
            $table->string('bukti_dp')->nullable();
            $table->string('bank_pengirim_pelunasan')->nullable();
            $table->string('bukti_pelunasan')->nullable();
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

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
