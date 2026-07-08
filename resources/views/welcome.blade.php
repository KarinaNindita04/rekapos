<!DOCTYPE html>
<html>
<head>
    <title>Sistem Rekapitulasi Transaksi Harian Kantor Pos</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            background:#ff6600;
            position:fixed;
            color:white;
        }

        .sidebar h2{
            text-align:center;
            padding:20px;
        }

        .sidebar ul{
            list-style:none;
            padding:0;
        }

        .sidebar ul li{
            padding:15px 20px;
        }

        .sidebar ul li:hover{
            background:#e65c00;
            cursor:pointer;
        }

        .content{
            margin-left:250px;
            padding:30px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

    </style>
</head>

<body>

<div class="sidebar">

<h2>KANTOR POS</h2>

<ul>
<li>Dashboard</li>
<li>Transaksi Harian</li>
<li>Penerimaan</li>
<li>Pengeluaran</li>
<li>Laporan</li>
<li>Master Data</li>
</ul>

</div>

<div class="content">

<h1>Dashboard</h1>

<div style="display:flex; gap:20px; margin-bottom:20px;">

<div class="card" style="width:250px;">
<h3>Total Pendapatan Hari Ini</h3>
<h2>Rp 0</h2>
</div>

<div class="card" style="width:250px;">
<h3>Total Pengeluaran Hari Ini</h3>
<h2>Rp 0</h2>
</div>

<div class="card" style="width:250px;">
<h3>Jumlah Transaksi</h3>
<h2>0</h2>
</div>

</div>

<div class="card">

<h2>Sistem Informasi Rekapitulasi dan Arsip Laporan Transaksi Harian</h2>

<p>
PT Pos Indonesia (Persero) Parapat Sumatra Utara
</p>

</div>

</div>
</body>
</html>