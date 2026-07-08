<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('closing_kas', function (Blueprint $table) {
    $table->id();

    $table->date('tanggal');
    $table->string('periode')->nullable(); // 2026-06
    $table->string('admin')->nullable();

    $table->bigInteger('total_penerimaan')->default(0);
    $table->bigInteger('total_pengeluaran')->default(0);
    $table->bigInteger('saldo')->default(0);

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('closing_kas');
    }
};