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
        Schema::table('datawalas', function (Blueprint $table) {
            // Drop foreign key dulu
            $table->dropForeign(['idguru']);
            // Drop unique constraint
            $table->dropUnique(['idguru']);
            // Buat ulang foreign key tanpa unique
            $table->foreign('idguru')->references('idguru')->on('dataguru')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datawalas', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['idguru']);
            // Tambah unique lagi
            $table->unique('idguru');
            // Buat ulang foreign key dengan unique
            $table->foreign('idguru')->references('idguru')->on('dataguru')->onDelete('cascade');
        });
    }
};
