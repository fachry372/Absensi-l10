<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('users')->onDelete('cascade'); // user = akun kelas
            $table->date('tanggal');
            $table->string('nama_guru');
            $table->enum('keterangan', ['hadir', 'izin', 'sakit', 'alfa']);
            $table->text('alasan')->nullable(); // hanya wajib jika keterangan = izin
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('absensis');
    }
};
