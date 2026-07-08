<!DOCTYPE html>
<html>
<head>
    <title>Arsip Transaksi</title>

 <style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#fff4ea;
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
    padding:25px;
    border-radius:18px;

    border:1px solid #ffd6b3;

    box-shadow:
    0 8px 20px rgba(255,106,0,0.10);

    margin-bottom:25px;
}


/* HEADER */
h1{
    margin:0;
    font-size:28px;
    font-weight:800;
    color:#222;
}


p{
    margin-top:8px;
    color:#777;
}


/* HEADER TITLE */
.header-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
}


/* JUDUL DAFTAR BULAN */
h3{
    margin:0;
    font-size:20px;
    color:#333;
}



/* GRID BULAN */
.bulan-list{

    display:grid;

    grid-template-columns:
    repeat(auto-fill,minmax(160px,1fr));

    gap:18px;

    margin-top:20px;

}



/* BUTTON BULAN */
.bulan-item{

    background:
    linear-gradient(
        135deg,
        #ff6a00,
        #ff9d45
    );


    color:white;

    padding:18px;

    border-radius:15px;

    text-align:center;

    font-weight:700;

    font-size:16px;


    box-shadow:
    0 8px 18px rgba(255,106,0,0.25);


    transition:0.25s;

}



.bulan-item:hover{

    transform:
    translateY(-5px);

    box-shadow:
    0 12px 25px rgba(255,106,0,0.35);

}



.bulan-item a{

    color:white;

    text-decoration:none;

    display:block;

}



</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="card">
        <div class="header-title">
            <div>
                <h1>Arsip Transaksi Bulanan</h1>
                <p>Pilih bulan untuk melihat detail transaksi</p>
            </div>

            
        </div>
    </div>

    <!-- LIST BULAN -->
    <div class="card">
        <h3>Daftar Bulan</h3>

        <div class="bulan-list">

            @forelse($bulanList as $b)
                <div class="bulan-item">
                    <a href="{{ url('/transaksi/'.$b->bulan) }}">
                        {{ $b->bulan }}
                    </a>
                </div>
            @empty
                <p>Belum ada data transaksi</p>
            @endforelse

        </div>
    </div>

</div>

</body>
</html>