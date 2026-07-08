@extends('layouts.app')

@section('content')

<style>

.container-box{
    padding:20px;
}

h1{
    margin-bottom:5px;
}

.subtitle{
    color:#666;
    margin-bottom:20px;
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


/* FORM */
.form-grid{
    display:grid;
    grid-template-columns: repeat(4, 1fr);
    gap:10px;
    margin-bottom:10px;
}


input, select{
    padding:10px;
    border:1px solid #ffd0a3;
    border-radius:8px;
    width:100%;
    background:#fffdfb;
}


input:focus,
select:focus{
    outline:none;
    border-color:#ff6600;
}


/* BUTTON */
button{
    background:linear-gradient(135deg,#ff6600,#ff944d);
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

button:hover{
    background:#e85d00;
}


/* SUMMARY */
.summary{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin:20px 0;
}


.box{
    flex:1;
    min-width:180px;
    padding:15px;
    border-radius:12px;
    color:white;
    box-shadow:0 6px 15px rgba(255,106,0,0.2);
}


/* SEMUA BOX JADI ORANGE */
.green,
.blue,
.purple{
    background:linear-gradient(
        135deg,
        #ff6600,
        #ff9d45
    );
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


/* ACTION BUTTON */
.action-btn{
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:12px;
}


.edit{
    background:#ff8a00;
}


.delete{
    background:#e85d00;
}

</style>

<div class="container-box">

    <h1>Penerimaan</h1>
    <div class="subtitle">Kelola data penerimaan / pendapatan</div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:10px;border-radius:8px;margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- FORM --}}
    <div class="card">

        <form method="POST" action="{{ url('/penerimaan') }}">
            @csrf

            <div class="form-grid">

                {{-- AUTO TANGGAL --}}
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>

                {{-- JENIS --}}
                <select name="sumber" id="jenis" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="pospay">POSPAY</option>
                    <option value="paket pos">PAKET POS</option>
                    <option value="materai">MATERAI</option>
                </select>

                {{-- KATEGORI --}}
                <select name="kategori" id="kategori">
                    <option value="">-- Pilih Kategori --</option>
                </select>

                <input type="number" name="nominal" placeholder="Nominal" required>

            </div>

            <button type="submit">Simpan</button>

        </form>

    </div>

    {{-- SUMMARY --}}
    <div class="summary">

        <div class="box green">
            <h4>Total</h4>
            <h2>Rp {{ number_format($total ?? 0,0,',','.') }}</h2>
        </div>

        <div class="box blue">
            <h4>Hari Ini</h4>
            <h2>Rp {{ number_format($hari_ini ?? 0,0,',','.') }}</h2>
        </div>

       

    </div>
{{-- TABLE --}}
<div class="card">

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Sumber</th>
            <th>Kategori</th>
            <th>Nominal</th>
            <th>Aksi</th>
        </tr>

        @forelse($data as $d)
        <tr>
            <td>{{ $d->tanggal }}</td>
            <td>{{ $d->sumber }}</td>
            <td>{{ $d->kategori }}</td>
            <td>Rp {{ number_format($d->nominal,0,',','.') }}</td>

            <td>
                {{-- EDIT --}}
                <a href="{{ url('/penerimaan/'.$d->id.'/edit') }}" class="action-btn edit">
                    Edit
                </a>

                {{-- DELETE (AMAN + CONSISTENT) --}}
                <a href="{{ url('/penerimaan/'.$d->id.'/delete') }}"
                   class="action-btn delete"
                   onclick="return confirm('Yakin mau hapus data?')">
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

{{-- JS DROPDOWN --}}
<script>
const kategoriData = {
    pospay: [
        "listrik","telco","pdam","multifinance","bank chaneling","ticketing",
        "penerimaan negara","tv kabel","asuransi","deposit","e-wallet",
        "pendidikan","gas","online shopping","syariah",
        "penerimaan daerah","fd.remittance","voucher","gadai"
    ],

    "paket pos": [
        "surat pos",
        "shopee pos",
        "pengiriman barang"
    ]
};

document.getElementById('jenis').addEventListener('change', function () {
    let jenis = this.value;
    let kategori = document.getElementById('kategori');

    kategori.innerHTML = `<option value="">-- Pilih Kategori --</option>`;

    if (jenis === "materai") {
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