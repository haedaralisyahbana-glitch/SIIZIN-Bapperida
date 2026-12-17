<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_indikator_renstra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rencana_aksi_id')
                ->constrained('rencana_aksi')
                ->cascadeOnDelete();
            $table->foreignId('indikator_renstra_id')
                ->constrained('indikator_renstra')
                ->cascadeOnDelete();
            $table->year('tahun');
            $table->unsignedTinyInteger('triwulan');
            $table->string('formula_key', 50);
            $table->text('formula_snapshot');
            $table->decimal('target_nilai', 20, 4)->nullable();
            $table->decimal('capaian_formula', 20, 4)->nullable();
            $table->decimal('capaian_terpakai', 20, 4)->nullable();
            $table->json('operand_values')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->unique(['rencana_aksi_id', 'tahun', 'triwulan'], 'monitoring_metadata_ra_year_tw_unique');
            $table->index(['indikator_renstra_id', 'tahun', 'triwulan'], 'monitoring_metadata_indikator_year_tw_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_indikator_renstra');
    }
};
