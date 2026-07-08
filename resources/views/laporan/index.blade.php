@extends('layouts.app')

@section('content')

<style>

.container-box{
    padding:20px;
}


/* JUDUL */
.title{
    font-size:28px;
    font-weight:700;
    margin-bottom:5px;
}


.subtitle{
    color:#666;
    margin-bottom:20px;
}



/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}


/* BUTTON PDF */
.btn-pdf{

    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    );

    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;

}


.btn-pdf:hover{
    background:#e85d00;
}



/* SUMMARY */
.summary{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px;
}


.card-box{
    flex:1;
    min-width:220px;
    padding:15px;
    border-radius:12px;
    color:white;

    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    );

    box-shadow:
    0 6px 15px rgba(255,106,0,0.25);
}


/* HAPUS WARNA HIJAU BIRU */
.blue,
.green,
.orange{

    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    ) !important;

}



/* CARD TABLE */
.card{

    background:#fffaf5;

    padding:20px;

    border-radius:12px;

    border:1px solid #ffd6b3;

    box-shadow:
    0 4px 15px rgba(255,106,0,0.12);

    margin-bottom:20px;

}



/* TABLE */

table{

    width:100%;

    border-collapse:collapse;

    background:#fffaf5;

}


table th{

    background:#ff6600;

    color:white;

    padding:10px;

}


table td{

    padding:10px;

    border-bottom:1px solid #ffe0c2;

}


table tr:hover td{

    background:#fff2e5;

}



/* JUDUL SECTION */

.section-title{

    font-size:18px;

    font-weight:600;

    margin-bottom:10px;

}



</style>

<div class="container-box">

    <div class="top-bar">
        <div>
            <div class="title">Laporan Transaksi</div>
            <div class="subtitle">Rekapos (Penerimaan & Pengeluaran)</div>
        </div>

        <a href="{{ url('/laporan/pdf') }}" class="btn-pdf">
            Download PDF
        </a>
    </div>

    {{-- SUMMARY --}}
    <div class="summary">

        <div class="card-box green">
            <h4>Penerimaan Hari Ini</h4>
            <h2>Rp {{ number_format($total_penerimaan_hari_ini ?? 0,0,',','.') }}</h2>
        </div>

       

        <div class="card-box orange">
            <h4>Pengeluaran Hari Ini</h4>
            <h2>Rp {{ number_format($total_pengeluaran_hari_ini ?? 0,0,',','.') }}</h2>
        </div>

    </div>

    {{-- HARI INI --}}
    <div class="card">
        <div class="section-title">Transaksi Hari Ini</div>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Nominal</th>
            </tr>

            @forelse($penerimaan_hari_ini as $d)
            <tr>
                <td>{{ $d->tanggal }}</td>
                <td>Penerimaan</td>
                <td>{{ $d->kategori }}</td>
                <td>Rp {{ number_format($d->nominal,0,',','.') }}</td>
            </tr>
            @empty @endforelse

            @forelse($pengeluaran_hari_ini as $d)
            <tr>
                <td>{{ $d->tanggal }}</td>
                <td>Pengeluaran</td>
                <td>{{ $d->kategori }}</td>
                <td>Rp {{ number_format($d->nominal,0,',','.') }}</td>
            </tr>
            @empty @endforelse

        </table>
    </div>

  
</div>

@endsection