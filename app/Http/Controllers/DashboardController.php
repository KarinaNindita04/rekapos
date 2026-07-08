<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
{
    $today = Carbon::today();

    $total_penerimaan = Penerimaan::whereDate('tanggal', $today)
        ->whereNull('closing_date')
        ->sum('nominal');

    $total_pengeluaran = Pengeluaran::whereDate('tanggal', $today)
        ->whereNull('closing_date')
        ->sum('nominal');

    $saldo = $total_penerimaan - $total_pengeluaran;

    $transaksi_hari_ini =
        Penerimaan::whereDate('tanggal', $today)->whereNull('closing_date')->count()
        +
        Pengeluaran::whereDate('tanggal', $today)->whereNull('closing_date')->count();

    return view('dashboard', compact(
        'total_penerimaan',
        'total_pengeluaran',
        'saldo',
        'transaksi_hari_ini'
    ));
}
}