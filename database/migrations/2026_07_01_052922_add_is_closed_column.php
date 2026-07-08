<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =========================
        // TABLE PENERIMAANS
        // =========================
        Schema::table('penerimaans', function (Blueprint $table) {
            $table->boolean('is_closed')
                ->default(false)
                ->after('nominal'); // opsional biar rapi
        });

        // =========================
        // TABLE PENGELUARANS
        // =========================
        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->boolean('is_closed')
                ->default(false)
                ->after('nominal'); // opsional biar rapi
        });
    }

    public function down(): void
    {
        Schema::table('penerimaans', function (Blueprint $table) {
            $table->dropColumn('is_closed');
        });

        Schema::table('pengeluarans', function (Blueprint $table) {
            $table->dropColumn('is_closed');
        });
    }
};