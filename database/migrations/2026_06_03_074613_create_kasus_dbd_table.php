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
        Schema::create('kasus_dbd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatans');
            $table->foreignId('puskesmas_id')->constrained('puskesmas');
            $table->date('tanggal');
            $table->unsignedSmallInteger('laki_laki')->default(0);
            $table->unsignedSmallInteger('perempuan')->default(0);
            $table->unsignedSmallInteger('total_kasus')->default(0);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['puskesmas_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasus_dbd');
    }
};
