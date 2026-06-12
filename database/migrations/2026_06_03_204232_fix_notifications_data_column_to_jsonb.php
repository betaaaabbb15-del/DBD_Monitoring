<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Versi Baru (MySQL Compatible)
        Schema::table('notifications', function (Blueprint $table) {
            $table->json('data')->change();
        });

        // Versi Lama (PostgreSQL Only) - Di-komen untuk kebutuhan deploy
        // DB::statement('ALTER TABLE notifications ALTER COLUMN data TYPE jsonb USING data::jsonb');
    }

    public function down(): void
    {
        // Versi Baru (MySQL Compatible)
        Schema::table('notifications', function (Blueprint $table) {
            $table->text('data')->change();
        });

        // Versi Lama (PostgreSQL Only) - Di-komen untuk kebutuhan deploy
        // DB::statement('ALTER TABLE notifications ALTER COLUMN data TYPE text USING data::text');
    }
};