<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libur_mua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            $table->date('tanggal_libur');
            $table->string('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libur_mua');
    }
};
