<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('closing_kas', function (Blueprint $table) {
            $table->string('periode')->nullable();
            $table->string('admin')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('closing_kas', function (Blueprint $table) {
            $table->dropColumn(['periode', 'admin']);
        });
    }
};