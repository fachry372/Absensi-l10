<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJumlahPertemuanTable extends Migration
{
    public function up()
    {
        Schema::create('jumlah_pertemuan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kelas_id');
            $table->unsignedBigInteger('guru_id');
            $table->integer('jml_minggu')->nullable();
            $table->integer('jml_pertemuan_per_minggu')->nullable();
            $table->timestamps();

            $table->foreign('kelas_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('guru_id')->references('id')->on('gurus')->onDelete('cascade');
            $table->unique(['kelas_id', 'guru_id']); // supaya tidak dobel
        });
    }

    public function down()
    {
        Schema::dropIfExists('jumlah_pertemuan');
    }
}
