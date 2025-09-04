<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNoHpToGurusTable extends Migration
{
    public function up()
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->string('no_hp')->nullable()->after('nama');
        });
    }

    public function down()
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn('no_hp');
        });
    }
}
