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
        Schema::create('rencana_aksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()
                ->constrained('rencana_aksi')->cascadeOnDelete();
            $table->year('tahun');
            $table->string('jenis', 50);
            $table->text('nama')->nullable();
            $table->text('indikator_kinerja_utama')->nullable();
            $table->text('indikator')->nullable();
            $table->string('target_indikator')->nullable();
            $table->decimal('target_tw1', 15, 2)->nullable();
            $table->decimal('target_tw2', 15, 2)->nullable();
            $table->decimal('target_tw3', 15, 2)->nullable();
            $table->decimal('target_tw4', 15, 2)->nullable();
            $table->decimal('anggaran_rp', 20, 2)->default(0);
            $table->string('penanggung_jawab')->nullable();
            $table->json('jadwal_bulan')->nullable();
            $table->timestamps();

            $table->index(['parent_id', 'tahun']);
            $table->index(['tahun', 'jenis']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rencana_aksi');
    }
};
