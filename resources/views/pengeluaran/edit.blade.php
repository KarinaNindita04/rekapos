@extends('layouts.app')

@section('content')

<style>
.container{
    max-width:600px;
    margin:40px auto;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

h2{
    margin-bottom:20px;
    font-size:22px;
}

label{
    font-size:13px;
    font-weight:600;
    color:#444;
}

input, select{
    width:100%;
    padding:12px;
    margin-top:6px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:10px;
}

input:focus, select:focus{
    border-color:#dc3545;
}

.btn-update{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#dc3545;
    color:white;
    font-weight:600;
    cursor:pointer;
}

.btn-back{
    display:inline-block;
    margin-bottom:15px;
    text-decoration:none;
    color:#666;
    font-size:13px;
}
</style>

<div class="container">

    <a href="{{ url('/pengeluaran') }}" class="btn-back">← Kembali</a>

    <div class="card">

        <h2>Edit Pengeluaran</h2>

        <form method="POST" action="{{ url('/pengeluaran/'.$edit->id.'/update') }}">
            @csrf

            {{-- TANGGAL --}}
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $edit->tanggal }}" required>

            {{-- JENIS (DROPDOWN FIX) --}}
            <label>Jenis Pengeluaran</label>
            <select name="jenis" id="jenis" required>
                <option value="">-- Pilih Jenis --</option>

                <option value="weselpos" {{ $edit->jenis == 'weselpos' ? 'selected' : '' }}>
                    Weselpos
                </option>

                <option value="transfer pusat" {{ $edit->jenis == 'transfer pusat' ? 'selected' : '' }}>
                    Transfer Pusat
                </option>

                <option value="utang pospay" {{ $edit->jenis == 'utang pospay' ? 'selected' : '' }}>
                    Utang Pospay
                </option>
            </select>

            {{-- KATEGORI (DROPDOWN DINAMIS) --}}
            <label>Kategori</label>
            <select name="kategori" id="kategori" required>
                <option value="">-- Pilih Kategori --</option>
            </select>

            {{-- NOMINAL --}}
            <label>Nominal</label>
            <input type="number" name="nominal" value="{{ $edit->nominal }}" required>

            <button type="submit" class="btn-update">Update Data</button>

        </form>

    </div>

</div>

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

let jenis = document.getElementById('jenis');
let kategori = document.getElementById('kategori');

// load awal
function loadKategori(jenisVal, selected = null){
    kategori.innerHTML = `<option value="">-- Pilih Kategori --</option>`;

    if(jenisVal === "utang pospay"){
        kategori.innerHTML = `<option value="-">-</option>`;
        return;
    }

    if(kategoriData[jenisVal]){
        kategoriData[jenisVal].forEach(v => {
            let sel = (v === selected) ? 'selected' : '';
            kategori.innerHTML += `<option value="${v}" ${sel}>${v}</option>`;
        });
    }
}

// set awal data edit
loadKategori(jenis.value, "{{ $edit->kategori }}");

// kalau jenis diganti
jenis.addEventListener('change', function(){
    loadKategori(this.value);
});
</script>

@endsection