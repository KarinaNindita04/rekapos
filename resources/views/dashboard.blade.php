@extends('layouts.app')

@section('content')

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:#fff1e6;
}


/* MAIN AREA */
.main{
    padding:20px;
    position:relative;
}


/* USER HEADER */
.user-card{
    background:#fff8f2;
    padding:15px 20px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:12px;
    box-shadow:0 5px 15px rgba(255,106,0,0.08);
}


/* JUDUL */
h2{
    margin-top:20px;
    color:#222;
}

small{
    color:#777;
}


/* GRID TETAP 4 KE SAMPING */
.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-top:20px;
}


/* CARD */
.card{
    background:#fff7ef;
    border-radius:16px;
    padding:18px;

    border:1px solid #ffd2ad;

    box-shadow:
    0 6px 18px rgba(255,106,0,0.10);

    transition:0.2s;
}


.card:hover{
    transform:translateY(-3px);
}


/* TEXT CARD */
.card h4{
    color:#777;
}

.card h3{
    color:#222;
}



/* ICON */
.icon{
    width:48px;
    height:48px;
    border-radius:12px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;
}


/* WARNA ICON */
.green{
    background:#28a745;
}

.red{
    background:#dc3545;
}

.blue{
    background:#007bff;
}

.orange{
    background:#ff8500;
}



/* KETERANGAN */
.box{
    background:#fff7ef;

    margin-top:20px;

    padding:20px;

    border-radius:16px;

    border:1px solid #ffd2ad;

    box-shadow:
    0 6px 18px rgba(255,106,0,0.10);
}


/* AKTIVITAS */
.activity{
    display:flex;
    gap:10px;
    padding:10px 0;

    border-bottom:1px solid #f2d8c2;
}


.badge{
    width:28px;
    height:28px;
    border-radius:8px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;
}

</style>

<!-- HEADER -->
<div class="header">
    <div>
        <h2>Dashboard</h2>
        <small>Ringkasan aktivitas dan informasi bisnis</small>
    </div>
</div>

<!-- GRID CARD -->
<div class="grid">

    <div class="card">
        <div class="left">
            <h4>Penerimaan</h4>
            <h3>
                Rp {{ number_format($total_penerimaan ?? 0,0,',','.') }}
            </h3>
        </div>
        <div class="icon green">↓</div>
    </div>

    <div class="card">
        <div class="left">
            <h4>Pengeluaran</h4>
            <h3>
                Rp {{ number_format($total_pengeluaran ?? 0,0,',','.') }}
            </h3>
        </div>
        <div class="icon red">↑</div>
    </div>

    <div class="card">
        <div class="left">
            <h4>Saldo</h4>
            <h3>
                Rp {{ number_format($saldo ?? 0,0,',','.') }}
            </h3>
        </div>
        <div class="icon blue">💳</div>
    </div>

    <div class="card">
        <div class="left">
            <h4>Transaksi Hari Ini</h4>
            <h3>{{ $transaksi_hari_ini ?? 0 }}</h3>
        </div>
        <div class="icon orange">#</div>
    </div>

</div>

<!-- CONTENT -->
<div class="content-grid">


    <div class="box">
        <h4>Keterangan</h4>

        <div class="activity">
            <div class="badge green">P</div>
            <div>Penerimaan dicatat</div>
        </div>

        <div class="activity">
            <div class="badge red">P</div>
            <div>Pengeluaran dicatat</div>
        </div>

        <div class="activity">
            <div class="badge blue">T</div>
            <div>Transaksi harian</div>
        </div>

    </div>

</div>

@endsection