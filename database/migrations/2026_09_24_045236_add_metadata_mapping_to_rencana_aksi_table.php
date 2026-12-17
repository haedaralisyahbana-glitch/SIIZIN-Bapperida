<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->foreignId('indikator_renstra_id')
                ->nullable()
                ->constrained('indikator_renstra')
                ->nullOnDelete();
            $table->string('metadata_mapping_source', 20)->nullable();
            $table->index('indikator_renstra_id');
        });
    }

    public function down(): void
    {
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->dropForeign(['indikator_renstra_id']);
            $table->dropIndex(['indikator_renstra_id']);
            $table->dropColumn(['indikator_renstra_id', 'metadata_mapping_source']);
        });
    }
};
