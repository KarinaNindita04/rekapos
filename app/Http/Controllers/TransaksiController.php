<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerimaan;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // =========================
    // LIST BULAN (ARSIP)
    // =========================
    public function index()
    {
        $bulanList = DB::table('penerimaans')
            ->selectRaw("strftime('%Y-%m', tanggal) as bulan")
            ->union(
                DB::table('pengeluarans')
                    ->selectRaw("strftime('%Y-%m', tanggal) as bulan")
            )
            ->distinct()
            ->orderBy('bulan', 'desc')
            ->get();

        return view('transaksi.index', compact('bulanList'));
    }

    // =========================
    // DETAIL PER BULAN
    // =========================
    public function show($bulan)
    {
        $penerimaan = Penerimaan::whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
            ->get();

        $pengeluaran = Pengeluaran::whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
            ->get();

        $total_penerimaan = $penerimaan->sum('nominal');
        $total_pengeluaran = $pengeluaran->sum('nominal');
        $saldo = $total_penerimaan - $total_pengeluaran;

        return view('transaksi.detail', compact(
            'bulan',
            'penerimaan',
            'pengeluaran',
            'total_penerimaan',
            'total_pengeluaran',
            'saldo'
        ));
    }

    // =========================
    // PDF PER BULAN
    // =========================
    public function pdf($bulan)
    {
        $penerimaan = Penerimaan::whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
            ->get();

        $pengeluaran = Pengeluaran::whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
            ->get();

        $total_penerimaan = $penerimaan->sum('nominal');
        $total_pengeluaran = $pengeluaran->sum('nominal');
        $saldo = $total_penerimaan - $total_pengeluaran;

        $admin_nama = auth()->user()->name ?? '-';
        $admin_nip  = auth()->user()->nip ?? '-';

        $pdf = \PDF::loadView('transaksi.pdf', compact(
            'bulan',
            'penerimaan',
            'pengeluaran',
            'total_penerimaan',
            'total_pengeluaran',
            'saldo',
            'admin_nama',
            'admin_nip'
        ));

        return $pdf->download("transaksi-$bulan.pdf");
    }
}