<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monitoring_rencana_aksi', function (Blueprint $table) {
            $table->index('rencana_aksi_id', 'monitoring_ra_node_index');
            $table->dropUnique(['rencana_aksi_id', 'triwulan']);
            $table->unique(['rencana_aksi_id', 'tahun', 'triwulan'], 'monitoring_ra_year_tw_unique');
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_rencana_aksi', function (Blueprint $table) {
            $table->dropUnique('monitoring_ra_year_tw_unique');
            $table->unique(['rencana_aksi_id', 'triwulan'], 'monitoring_ra_tw_unique');
            $table->dropIndex('monitoring_ra_node_index');
        });
    }
};
