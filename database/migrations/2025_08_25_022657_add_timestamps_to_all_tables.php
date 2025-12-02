<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimestampsToAllTables extends Migration
{
    public function up()
    {
        // Tambahkan timestamps ke users
        Schema::table('users', function (Blueprint $table) {
            $table->timestamps();
        });

        // Tambahkan timestamps ke kos
        Schema::table('kos', function (Blueprint $table) {
            $table->timestamps();
        });

        // Tambahkan timestamps ke kos_fasilities
        Schema::table('kos_fasilities', function (Blueprint $table) {
            $table->timestamps();
        });

        // Tambahkan timestamps ke kos_image
        Schema::table('kos_image', function (Blueprint $table) {
            $table->timestamps();
        });

        // Tambahkan timestamps ke books
        Schema::table('books', function (Blueprint $table) {
            $table->timestamps();
        });

        // Tambahkan timestamps ke reviews
        Schema::table('reviews', function (Blueprint $table) {
            $table->timestamps();
        });
    }

    public function down()
    {
        // Drop timestamps jika rollback
        Schema::table('users', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('kos', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('kos_fasilities', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('kos_image', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropTimestamps();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
}