<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            if (! Schema::hasColumn('pohon_kinerja', 'target_output')) {
                $table->string('target_output')->nullable()->after('deskripsi');
            }
            if (! Schema::hasColumn('pohon_kinerja', 'sumber_dana')) {
                $table->string('sumber_dana')->nullable()->after('target_output');
            }
            if (! Schema::hasColumn('pohon_kinerja', 'pagu_anggaran')) {
                $table->decimal('pagu_anggaran', 20, 2)->default(0)->after('sumber_dana');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pohon_kinerja', function (Blueprint $table) {
            $table->dropColumn(['target_output', 'sumber_dana', 'pagu_anggaran']);
        });
    }
};
