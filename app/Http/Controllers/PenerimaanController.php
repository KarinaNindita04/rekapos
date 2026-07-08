<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenerimaanController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // =========================
        // DATA AKTIF (BELUM CLOSING)
        // =========================
        $data = Penerimaan::whereNull('closing_date')
            ->latest()
            ->get();

        // TOTAL AKTIF
        $total = Penerimaan::whereNull('closing_date')
            ->sum('nominal');

        // HARI INI (BELUM CLOSING)
        $hari_ini = Penerimaan::whereDate('tanggal', $today)
            ->whereNull('closing_date')
            ->sum('nominal');

        return view('penerimaan.index', compact(
            'data',
            'total',
            'hari_ini'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'  => 'required|date',
            'sumber'   => 'required|string',
            'nominal'  => 'required'
        ]);

        Penerimaan::create([
            'tanggal'  => $request->tanggal,
            'sumber'   => $request->sumber,
            'kategori' => $request->kategori ?? '-',
            'nominal'  => (int) preg_replace('/[^0-9]/', '', $request->nominal),

            // 🔥 penting: status aktif
            'closing_date' => null,
        ]);

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        $data = Penerimaan::findOrFail($id);
        return view('penerimaan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'sumber'  => 'required|string',
            'nominal' => 'required'
        ]);

        $data = Penerimaan::findOrFail($id);

        $data->update([
            'tanggal'  => $request->tanggal,
            'sumber'   => $request->sumber,
            'kategori' => $request->kategori ?? '-',
            'nominal'  => (int) preg_replace('/[^0-9]/', '', $request->nominal),
        ]);

        return redirect('/penerimaan')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Penerimaan::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}