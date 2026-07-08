<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClosingKas extends Model
{
    protected $fillable = [
        'tanggal',
        'periode',
        'admin',
        'total_penerimaan',
        'total_pengeluaran',
        'saldo'
    ];
}