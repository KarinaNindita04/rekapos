@extends('layouts.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


@if(session('success'))

<script>
Swal.fire({
    title: 'Berhasil!',
    text: "{{ session('success') }}",
    icon: 'success',
    confirmButtonColor:'#ff6600',
    confirmButtonText:'OK',
    background:'#fffaf5'
});
</script>

@endif


<style>

.closing-container{
    padding:20px;
}


.title{
    font-size:28px;
    font-weight:700;
    margin-bottom:20px;
}


/* BUTTON */
.btn-closing{
    background:linear-gradient(135deg,#ff6600,#ff9d45);
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    box-shadow:0 5px 15px rgba(255,102,0,0.25);
}


.btn-closing:hover{
    background:#e85d00;
}



/* TABLE CARD */

.table-card{

    margin-top:25px;
    background:#fffaf5;
    padding:20px;
    border-radius:15px;
    border:1px solid #ffd6b3;
    box-shadow:0 5px 15px rgba(255,102,0,0.1);

}


table{
    width:100%;
    border-collapse:collapse;
}


table th{

    background:#ff6600;
    color:white;
    padding:12px;
}


table td{

    padding:12px;
    border-bottom:1px solid #ffe0c2;

}


table tr:hover td{

    background:#fff2e5;

}


.empty{

    text-align:center;
    color:#777;

}


</style>



<div class="closing-container">


<h2 class="title">
    Closing Kas
</h2>



<!-- FORM CLOSING -->

<form method="POST" action="{{ url('/closing-kas') }}" id="closingForm">

@csrf


<button type="button"
onclick="confirmClosing()"
class="btn-closing">

+ Buat Closing Kas

</button>


</form>




<!-- TABLE -->

<div class="table-card">


<table>


<tr>

<th>Tanggal</th>
<th>Penerimaan</th>
<th>Pengeluaran</th>
<th>Saldo</th>

</tr>



@forelse($data as $d)

<tr>

<td>{{ $d->tanggal }}</td>

<td>
Rp {{ number_format($d->total_penerimaan,0,',','.') }}
</td>


<td>
Rp {{ number_format($d->total_pengeluaran,0,',','.') }}
</td>


<td>
Rp {{ number_format($d->saldo,0,',','.') }}
</td>


</tr>


@empty


<tr>

<td colspan="4" class="empty">
Belum ada data closing
</td>

</tr>


@endforelse



</table>


</div>


</div>





<script>

function confirmClosing(){

Swal.fire({

title:'Tutup REKAPOS?',

text:'Apakah anda yakin ingin menutup rekap kas hari ini?',

icon:'warning',

showCancelButton:true,


confirmButtonText:'Ya, Tutup',

cancelButtonText:'Batal',


confirmButtonColor:'#ff6600',

cancelButtonColor:'#999',


background:'#fffaf5',

color:'#333'


}).then((result)=>{


if(result.isConfirmed){

document.getElementById("closingForm").submit();

}


});


}


</script>


@endsection