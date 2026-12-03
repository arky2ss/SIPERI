<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mua', function (Blueprint $table) {
            $table->id();
            $table->string('foto')->nullable();
            $table->string('nama_mua');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('spesialisasi');
            $table->string('pengalaman');
            $table->string('kontak', 20);
            $table->enum('status', ['Tersedia', 'Libur'])->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mua');
    }
};
