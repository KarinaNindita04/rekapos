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
        Schema::create('transaksi_bulanans', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->string('jenis');
    $table->string('kategori')->nullable();
    $table->bigInteger('nominal');
    $table->string('bulan');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_bulanans');
    }
};
