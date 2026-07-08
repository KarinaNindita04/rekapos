<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tutupan Harian</title>

    <style>
        body {
            font-family: Arial;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        h3 {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        .total {
            margin-top: 10px;
            font-weight: bold;
        }

        .saldo {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body>

<h2>LAPORAN TUTUPAN HARIAN KANTOR POS PARAPAT</h2>
<p style="text-align:center;">
    Tanggal: {{ date('d-m-Y') }}
</p>

{{-- ================= PEMASUKAN ================= --}}
<div>
    <h3>A. PEMASUKAN</h3>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Nominal</th>
        </tr>

        @forelse($penerimaan as $p)
        <tr>
            <td>{{ $p->tanggal ?? '-' }}</td>
            <td>{{ $p->kategori ?? '-' }}</td>
            <td>Rp {{ number_format($p->nominal ?? 0,0,',','.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">Tidak ada data pemasukan</td>
        </tr>
        @endforelse
    </table>

    <div class="total">
        TOTAL PEMASUKAN:
        Rp {{ number_format($penerimaan->sum('nominal') ?? 0,0,',','.') }}
    </div>
</div>

{{-- ================= PENGELUARAN ================= --}}
<div>
    <h3>B. PENGELUARAN</h3>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Nominal</th>
        </tr>

        @forelse($pengeluaran as $q)
        <tr>
            <td>{{ $q->tanggal ?? '-' }}</td>
            <td>{{ $q->kategori ?? '-' }}</td>
            <td>Rp {{ number_format($q->nominal ?? 0,0,',','.') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">Tidak ada data pengeluaran</td>
        </tr>
        @endforelse
    </table>

    <div class="total">
        TOTAL PENGELUARAN:
        Rp {{ number_format($pengeluaran->sum('nominal') ?? 0,0,',','.') }}
    </div>
</div>

{{-- ================= SALDO ================= --}}
@php
    $total_pemasukan = $penerimaan->sum('nominal') ?? 0;
    $total_pengeluaran = $pengeluaran->sum('nominal') ?? 0;
    $saldo = $total_pemasukan - $total_pengeluaran;
@endphp

<div class="saldo">
    SALDO SAAT INI <br>
    Rp {{ number_format($saldo,0,',','.') }}
</div>

{{-- ================= ADMIN ================= --}}
<div class="footer">
    <p>Parapat, {{ date('d-m-Y') }}</p>

    <p><b>Admin Loket</b></p>
    <br><br>

    <p><b>{{ auth()->user()->name ?? '-' }}</b></p>
    <p>NIP. {{ auth()->user()->nip ?? '-' }}</p>
</div>

</body>
</html>