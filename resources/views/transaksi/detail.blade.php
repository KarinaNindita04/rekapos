<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi Bulanan</title>
<style>

body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:#fff3e8;
    margin:0;
}


/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}


/* CARD UTAMA */
.card{
    background:#fffaf5;
    padding:20px;
    border-radius:16px;
    border:1px solid #ffd6b3;
    box-shadow:0 6px 18px rgba(255,106,0,0.10);
    margin-bottom:20px;
}


/* JUDUL */
h1,h2,h3{
    margin:5px 0;
    color:#222;
}



/* ================= DASHBOARD TOTAL ================= */

.dashboard{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:20px;
}


/* BOX TOTAL */
.box{
    flex:1;
    padding:20px;
    border-radius:15px;
    color:white;
    min-width:200px;

    background:linear-gradient(
        135deg,
        #ff6a00,
        #ff9d45
    );

    box-shadow:
    0 8px 18px rgba(255,106,0,0.25);
}


/* HAPUS WARNA LAMA */
.green,
.red,
.blue{
    background:linear-gradient(
        135deg,
        #ff6a00,
        #ff9d45
    );
}



/* ================= TABLE ================= */

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:12px;
    overflow:hidden;
}


table th{
    background:#ff6a00;
    color:white;
    padding:12px;
    font-weight:600;
}


table td{
    padding:12px;
    border-bottom:1px solid #eee;
}


table tr:hover{
    background:#fff5ed;
}



/* LINK */
a{
    text-decoration:none;
    color:#333;
}



/* BACK BUTTON */
.back{
    display:inline-block;
    margin-bottom:10px;
    color:#ff6a00;
    font-weight:600;
}



/* PDF BUTTON */
.pdf-btn{

    float:right;

    background:linear-gradient(
        135deg,
        #ff6a00,
        #ff8a1f
    );

    color:white;

    padding:10px 16px;

    border-radius:8px;

    font-weight:600;

    box-shadow:
    0 5px 12px rgba(255,106,0,0.25);
}


.pdf-btn:hover{

    background:#e85d00;

}

</style>

</head>
<body>

<div class="container">

    <!-- BACK -->
    <a class="back" href="{{ url('/transaksi') }}">← Kembali</a>

    <!-- HEADER -->
    <div class="card">
        <h1>Transaksi Bulan {{ $bulan }}</h1>

        <a class="pdf-btn" href="{{ url('/transaksi/'.$bulan.'/pdf') }}">
            Download PDF
        </a>
    </div>

    <!-- SUMMARY -->
    <div class="dashboard">

        <div class="box green">
            <h3>Total Penerimaan</h3>
            <h2>Rp {{ number_format($total_penerimaan ?? 0,0,',','.') }}</h2>
        </div>

        <div class="box red">
            <h3>Total Pengeluaran</h3>
            <h2>Rp {{ number_format($total_pengeluaran ?? 0,0,',','.') }}</h2>
        </div>

        <div class="box blue">
            <h3>Saldo</h3>
            <h2>Rp {{ number_format($saldo ?? 0,0,',','.') }}</h2>
        </div>

    </div>

    <!-- TABLE PENERIMAAN -->
    <div class="card">
        <h3>Penerimaan</h3>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Sumber</th>
                <th>Kategori</th>
                <th>Nominal</th>
            </tr>

            @forelse($penerimaan as $p)
            <tr>
                <td>{{ $p->tanggal }}</td>
                <td>{{ $p->sumber }}</td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Tidak ada data penerimaan</td>
            </tr>
            @endforelse

        </table>
    </div>

    <!-- TABLE PENGELUARAN -->
    <div class="card">
        <h3>Pengeluaran</h3>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Nominal</th>
            </tr>

            @forelse($pengeluaran as $p)
            <tr>
                <td>{{ $p->tanggal }}</td>
                <td>{{ $p->jenis }}</td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;">Tidak ada data pengeluaran</td>
            </tr>
            @endforelse

        </table>
    </div>

</div>

</body>
</html>