@extends('layouts.app')

@section('content')

<style>

body{
    font-family:Arial, sans-serif;
    background:#fff4e8;
    margin:0;
}


.container{
    width:90%;
    margin:auto;
    margin-top:30px;
}


/* CARD */
.card{
    background:#fffaf5;
    padding:20px;
    border-radius:12px;
    border:1px solid #ffd6b3;
    box-shadow:0 4px 15px rgba(255,106,0,0.12);
    margin-bottom:20px;
}


/* INPUT */
input,select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ffd0a3;
    border-radius:8px;
    background:#fffdfb;
}


input:focus,
select:focus{
    outline:none;
    border-color:#ff6600;
}


/* BUTTON */
button{
    background:linear-gradient(135deg,#ff6600,#ff9d45);
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}


button:hover{
    background:#e85d00;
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


/* DASHBOARD */
.dashboard{
    display:flex;
    gap:15px;
    margin-bottom:20px;
}


/* BOX TOTAL */
.box{
    flex:1;
    padding:15px;
    border-radius:12px;
    color:white;

    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    );

    box-shadow:0 6px 15px rgba(255,106,0,0.25);
}


.box h3{
    margin:0;
}


.box h2{
    margin:5px 0 0 0;
}


/* SEMUA BOX JADI ORANGE */
.total,
.hari,
.bulan{
    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    );
}



/* AKSI */
.aksi a{
    margin-right:10px;
    text-decoration:none;
    font-weight:bold;
}


.edit{
    color:#ff6600;
}


.hapus{
    color:#e85d00;
}

</style>

</head>
<body>

<div class="container">

    <!-- FORM INPUT -->
    <div class="card">

        <h1>Input Pengeluaran</h1>

        <form method="POST" action="{{ url('/pengeluaran') }}">
            @csrf

            <!-- TANGGAL AUTO -->
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>

            <!-- JENIS -->
            <label>Jenis Pengeluaran</label>
            <select name="jenis" id="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="weselpos">Weselpos</option>
                <option value="transfer pusat">Transfer Pusat</option>
                <option value="utang pospay">Utang Pospay</option>
            </select>

            <!-- KATEGORI -->
            <label>Kategori</label>
            <select name="kategori" id="kategori">
                <option value="">-- Pilih Kategori --</option>
            </select>

            <!-- NOMINAL -->
            <label>Nominal</label>
            <input type="number" name="nominal" required>

            <button type="submit">Simpan Pengeluaran</button>

        </form>

    </div>

    <!-- DASHBOARD -->
    <div class="dashboard">

        <div class="box total">
            <h3>Total Pengeluaran</h3>
            <h2>Rp {{ number_format($total ?? 0,0,',','.') }}</h2>
        </div>

        <div class="box hari">
            <h3>Hari Ini</h3>
            <h2>Rp {{ number_format($hari_ini ?? 0,0,',','.') }}</h2>
        </div>

        

    </div>

    <!-- TABLE -->
    <div class="card">

        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Nominal</th>
                <th>Aksi</th>
            </tr>

            @forelse($data as $d)
            <tr>
                <td>{{ $d->tanggal }}</td>
                <td>{{ $d->jenis ?? '-' }}</td>
                <td>{{ $d->kategori ?? '-' }}</td>
                <td>Rp {{ number_format($d->nominal,0,',','.') }}</td>

                <td class="aksi">
                    <a class="edit" href="/pengeluaran/{{ $d->id }}/edit">Edit</a>

                    <a href="/pengeluaran/{{ $d->id }}/delete"
   class="hapus"
   onclick="return confirm('Hapus data ini?')">
   Hapus
</a>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;">Belum ada data</td>
            </tr>
            @endforelse

        </table>

    </div>

</div>

<!-- JS FIX DROPDOWN -->
<script>
const kategoriData = {
    weselpos: [
        "Weselpos Prima",
        "Weselpos Instan",
        "Weselpos Kemitraan DN",
        "Weselpos LN",
        "Weselpos Kemitraan LN"
    ],

    "transfer pusat": [
        "BRI",
        "BCA",
        "MANDIRI",
        "BNI",
        "DLLN"
    ]
};

document.getElementById('jenis').addEventListener('change', function () {

    let jenis = this.value;
    let kategori = document.getElementById('kategori');

    kategori.innerHTML = `<option value="">-- Pilih Kategori --</option>`;

    if (jenis === "utang pospay") {
        kategori.innerHTML = `<option value="-">-</option>`;
        return;
    }

    if (kategoriData[jenis]) {
        kategoriData[jenis].forEach(v => {
            kategori.innerHTML += `<option value="${v}">${v}</option>`;
        });
    }
});
</script>

@endsection