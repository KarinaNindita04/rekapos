<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class PengeluaranController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // =========================
        // DATA AKTIF (BELUM CLOSING)
        // =========================
        $data = Pengeluaran::whereNull('closing_date')
            ->latest()
            ->get();

        // TOTAL AKTIF
        $total = Pengeluaran::whereNull('closing_date')
            ->sum('nominal');

        // HARI INI AKTIF
        $hari_ini = Pengeluaran::whereDate('tanggal', $today)
            ->whereNull('closing_date')
            ->sum('nominal');

        return view('pengeluaran.index', compact(
            'data',
            'total',
            'hari_ini'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis'   => 'required',
            'nominal' => 'required'
        ]);

        $kategori = $request->kategori ?? '-';

        if ($request->jenis === 'utang pospay') {
            $kategori = '-';
        }

        Pengeluaran::create([
            'tanggal'     => $request->tanggal,
            'jenis'       => $request->jenis,
            'kategori'    => $kategori,
            'keterangan'  => $request->keterangan ?? $request->jenis,
            'nominal'     => (int) preg_replace('/[^0-9]/', '', $request->nominal),

            // 🔥 penting untuk closing system
            'closing_date' => null,
        ]);

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $edit = Pengeluaran::findOrFail($id);
        return view('pengeluaran.edit', compact('edit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required',
            'jenis'   => 'required',
            'nominal' => 'required'
        ]);

        $data = Pengeluaran::findOrFail($id);

        $data->update([
            'tanggal'  => $request->tanggal,
            'jenis'    => $request->jenis,
            'kategori' => $request->kategori ?? '-',
            'nominal'  => (int) preg_replace('/[^0-9]/', '', $request->nominal),
        ]);

        return redirect('/pengeluaran')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Pengeluaran::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}