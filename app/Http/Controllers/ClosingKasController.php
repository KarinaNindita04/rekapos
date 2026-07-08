<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClosingKas;
use App\Models\Penerimaan;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class ClosingKasController extends Controller
{
    public function index()
    {
        $data = ClosingKas::latest()->get();
        return view('closing.index', compact('data'));
    }

    public function store(Request $request)
    {
        $today = Carbon::today();

        // =========================
        // HITUNG DATA HARI INI
        // =========================
        $total_penerimaan = Penerimaan::whereDate('tanggal', $today)->sum('nominal');

        $total_pengeluaran = Pengeluaran::whereDate('tanggal', $today)->sum('nominal');

        $saldo = $total_penerimaan - $total_pengeluaran;

        // =========================
        // SIMPAN SNAPSHOT CLOSING
        // =========================
        ClosingKas::create([
            'tanggal' => $today,
            'total_penerimaan' => $total_penerimaan,
            'total_pengeluaran' => $total_pengeluaran,
            'saldo' => $saldo,
        ]);

        // =========================
        // LOCK DATA (PAKAI closing_date)
        // =========================
        Penerimaan::whereDate('tanggal', $today)
            ->update([
                'closing_date' => $today
            ]);

        Pengeluaran::whereDate('tanggal', $today)
            ->update([
                'closing_date' => $today
            ]);

        return back()->with('success', 'Closing berhasil, data sudah dikunci');
    }
}