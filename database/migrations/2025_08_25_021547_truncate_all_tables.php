<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class TruncateAllTables extends Migration
{
    public function up()
    {
        // Nonaktifkan foreign key checks sementara untuk menghindari error
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('users')->truncate();
        DB::table('kos')->truncate();
        DB::table('kos_fasilities')->truncate();
        DB::table('kos_image')->truncate();
        DB::table('books')->truncate();
        DB::table('reviews')->truncate();

        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        // Tidak perlu rollback, karena ini hanya hapus data
    }
}