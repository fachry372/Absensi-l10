<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('absensis', function (Blueprint $table) {
        $table->unsignedTinyInteger('minggu_ke')->nullable()->after('tanggal');
        $table->unsignedTinyInteger('pertemuan_ke')->nullable()->after('minggu_ke');
    });
}

public function down(): void
{
    Schema::table('absensis', function (Blueprint $table) {
        $table->dropColumn(['minggu_ke', 'pertemuan_ke']);
    });
}

};
