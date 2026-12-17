<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indikator_id')
                ->constrained('indikator_kinerja')->cascadeOnDelete();
            $table->year('tahun');
            $table->decimal('target_tahun', 15, 2)->default(0);
            $table->decimal('target_t1', 15, 2)->default(0);
            $table->decimal('target_t2', 15, 2)->default(0);
            $table->decimal('target_t3', 15, 2)->default(0);
            $table->decimal('target_t4', 15, 2)->default(0);
            $table->decimal('pagu_rp', 20, 2)->default(0);
            $table->timestamps();

            $table->unique(['indikator_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_kinerja');
    }
};
