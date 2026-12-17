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
        Schema::create('realisasi_rencana_aksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rencana_aksi_id')
                ->constrained('rencana_aksi')
                ->cascadeOnDelete();
            $table->year('tahun');
            $table->json('realisasi_bulan')->nullable();
            $table->timestamps();

            $table->unique(['rencana_aksi_id', 'tahun']);
            $table->index('tahun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realisasi_rencana_aksi');
    }
};
