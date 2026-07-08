<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiBulanan extends Model
{
    protected $table = 'transaksi_bulanans';

    protected $fillable = [
        'tanggal',
        'jenis',
        'kategori',
        'nominal',
        'bulan'
    ];
}