<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->unique('indikator_renstra_id', 'rencana_aksi_metadata_unique');
        });
    }

    public function down(): void
    {
        Schema::table('rencana_aksi', function (Blueprint $table) {
            $table->dropUnique('rencana_aksi_metadata_unique');
        });
    }
};
