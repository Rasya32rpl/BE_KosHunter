<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToKosTable extends Migration
{
    public function up()
    {
        Schema::table('kos', function (Blueprint $table) {
            $table->text('description')->nullable(); // Deskripsi, boleh null
            $table->integer('total_rooms')->default(0); // Jumlah kamar total, default 0
            $table->integer('available_rooms')->default(0); // Jumlah kamar tersedia, default 0
        });
    }

    public function down()
    {
        Schema::table('kos', function (Blueprint $table) {
            $table->dropColumn(['description', 'total_rooms', 'available_rooms']);
        });
    }
}