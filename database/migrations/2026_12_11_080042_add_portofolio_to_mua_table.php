<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mua', function (Blueprint $table) {
            $table->text('portofolio')->nullable()->after('pengalaman');
        });
    }

    public function down(): void
    {
        Schema::table('mua', function (Blueprint $table) {
            $table->dropColumn('portofolio');
        });
    }
};
