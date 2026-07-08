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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('kategori');   // PosPay / SuratPos / PaketPos
        $table->string('subkategori'); // PLN / PDAM / Kilat Khusus dll
        $table->bigInteger('nominal');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.a
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
