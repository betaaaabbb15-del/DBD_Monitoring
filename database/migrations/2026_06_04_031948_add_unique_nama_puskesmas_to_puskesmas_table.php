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
        Schema::table('puskesmas', function (Blueprint $table) {
            $table->unique('nama_puskesmas');
        });
    }

    public function down(): void
    {
        Schema::table('puskesmas', function (Blueprint $table) {
            $table->dropUnique(['nama_puskesmas']);
        });
    }
};
