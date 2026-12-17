<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pohon_kinerja_id')
                ->constrained('pohon_kinerja')->cascadeOnDelete();
            $table->string('nama_iku');
            $table->string('satuan');
            $table->text('formula')->nullable();
            $table->enum('sifat_indikator', ['positive', 'negative'])->default('positive');
            $table->timestamps();

            $table->index('pohon_kinerja_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_kinerja');
    }
};
