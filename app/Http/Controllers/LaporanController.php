<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerimaan;
use App\Models\Pengeluaran;
use PDF;
use Carbon\Carbon;

class LaporanController extends Controller
{
   public function index()
{
    $today = Carbon::today();
    $month = Carbon::now()->month;
    $year  = Carbon::now()->year;

    // HARI INI
    $penerimaan_hari_ini = Penerimaan::whereDate('tanggal', $today)
        ->whereNull('closing_date')
        ->get();

    $pengeluaran_hari_ini = Pengeluaran::whereDate('tanggal', $today)
        ->whereNull('closing_date')
        ->get();

    // BULAN INI (ARSIP + AKTIF)
    $penerimaan_bulan_ini = Penerimaan::whereMonth('tanggal', $month)
        ->whereYear('tanggal', $year)
        ->get();

    $pengeluaran_bulan_ini = Pengeluaran::whereMonth('tanggal', $month)
        ->whereYear('tanggal', $year)
        ->get();

    $total_penerimaan_hari_ini = $penerimaan_hari_ini->sum('nominal');
    $total_pengeluaran_hari_ini = $pengeluaran_hari_ini->sum('nominal');

    $total_penerimaan_bulan_ini = $penerimaan_bulan_ini->sum('nominal');
    $total_pengeluaran_bulan_ini = $pengeluaran_bulan_ini->sum('nominal');

    $saldo_hari_ini = $total_penerimaan_hari_ini - $total_pengeluaran_hari_ini;
    $saldo_bulan_ini = $total_penerimaan_bulan_ini - $total_pengeluaran_bulan_ini;

    return view('laporan.index', compact(
        'penerimaan_hari_ini',
        'pengeluaran_hari_ini',
        'penerimaan_bulan_ini',
        'pengeluaran_bulan_ini',
        'total_penerimaan_hari_ini',
        'total_pengeluaran_hari_ini',
        'total_penerimaan_bulan_ini',
        'total_pengeluaran_bulan_ini',
        'saldo_hari_ini',
        'saldo_bulan_ini'
    ));
}

    public function pdf(Request $request)
{
    $tanggal = $request->tanggal ?? date('Y-m-d');

    // 🔥 FILTER HANYA TANGGAL YANG DIPILIH / HARI INI
    $penerimaan = Penerimaan::whereDate('tanggal', $tanggal)->get();
    $pengeluaran = Pengeluaran::whereDate('tanggal', $tanggal)->get();

    $data = $penerimaan->map(function ($item) {
        $item->jenis = 'Penerimaan';
        return $item;
    })->merge(
        $pengeluaran->map(function ($item) {
            $item->jenis = 'Pengeluaran';
            return $item;
        })
    )->sortBy('tanggal');

    $total_penerimaan = $penerimaan->sum('nominal');
    $total_pengeluaran = $pengeluaran->sum('nominal');
    $saldo = $total_penerimaan - $total_pengeluaran;

    $pdf = PDF::loadView('laporan.pdf', compact(
        'penerimaan',
        'pengeluaran',
        'data',
        'total_penerimaan',
        'total_pengeluaran',
        'saldo',
        'tanggal'
    ));

    return $pdf->download("laporan-$tanggal.pdf");
}
}