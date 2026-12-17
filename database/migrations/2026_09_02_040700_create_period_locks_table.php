<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('period_locks', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->unsignedTinyInteger('triwulan');
            $table->boolean('is_locked')->default(false);
            $table->foreignId('locked_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();

            $table->unique(['tahun', 'triwulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('period_locks');
    }
};
