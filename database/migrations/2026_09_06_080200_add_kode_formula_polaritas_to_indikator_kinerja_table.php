<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indikator_kinerja', function (Blueprint $table) {
            if (! Schema::hasColumn('indikator_kinerja', 'kode_iku')) {
                $table->string('kode_iku', 20)->nullable()->after('id')->index();
            }
            if (! Schema::hasColumn('indikator_kinerja', 'formula_komputasi')) {
                $table->text('formula_komputasi')->nullable()->after('formula');
            }
            if (! Schema::hasColumn('indikator_kinerja', 'polaritas')) {
                $table->string('polaritas', 20)->nullable()->default('favorable')->after('sifat_indikator');
            }
            if (! Schema::hasColumn('indikator_kinerja', 'target_default')) {
                $table->decimal('target_default', 15, 2)->nullable()->after('polaritas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('indikator_kinerja', function (Blueprint $table) {
            $table->dropColumn(['kode_iku', 'formula_komputasi', 'polaritas', 'target_default']);
        });
    }
};
