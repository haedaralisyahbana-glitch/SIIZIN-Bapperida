<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indikator_renstra', function (Blueprint $table) {
            $table->string('formula_key', 50)->default('manual')->index();
        });
    }

    public function down(): void
    {
        Schema::table('indikator_renstra', function (Blueprint $table) {
            $table->dropIndex(['formula_key']);
            $table->dropColumn('formula_key');
        });
    }
};
