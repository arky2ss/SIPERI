<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portofolio_mua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mua_id')->constrained('mua')->cascadeOnDelete();
            $table->string('foto');
            $table->string('keterangan', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portofolio_mua');
    }
};
