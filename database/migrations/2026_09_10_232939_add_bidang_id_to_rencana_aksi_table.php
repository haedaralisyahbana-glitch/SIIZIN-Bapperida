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
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->foreignId('bidang_id')->nullable()
                ->constrained('bidang')->nullOnDelete();
            $table->index('bidang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->dropIndex(['bidang_id']);
            $table->dropConstrainedForeignId('bidang_id');
        });
    }
};
