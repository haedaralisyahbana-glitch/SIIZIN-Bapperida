<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_renstra_tahun', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indikator_renstra_id')
                ->constrained('indikator_renstra')
                ->cascadeOnDelete();
            $table->year('tahun');
            $table->decimal('target', 20, 4)->nullable();
            $table->timestamps();

            $table->unique(['indikator_renstra_id', 'tahun']);
            $table->index('tahun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_renstra_tahun');
    }
};
