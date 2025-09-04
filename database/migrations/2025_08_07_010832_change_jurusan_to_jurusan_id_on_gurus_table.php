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
    Schema::table('gurus', function (Blueprint $table) {
    
        $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jurusan_id_on_gurus', function (Blueprint $table) {
            //
        });
    }
};
