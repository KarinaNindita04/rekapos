<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Bulanan</title>

    <style>
        body{
            font-family:Arial, sans-serif;
            font-size:12px;
            color:#333;
        }

        .header{
            text-align:center;
            margin-bottom:10px;
        }

        .header h2{
            margin:0;
        }

        .info{
            text-align:center;
            margin-bottom:10px;
            font-size:13px;
        }

        /* ADMIN BOX DI ATAS (INFO SAJA) */
        .admin-top{
            text-align:center;
            border:1px solid #ddd;
            padding:8px;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:20px;
        }

        table th{
            background:#ff6600;
            color:white;
            padding:8px;
            font-size:12px;
        }

        table td{
            padding:8px;
            border:1px solid #ddd;
        }

        .summary{
            margin-bottom:20px;
        }

        .box{
            padding:10px;
            border:1px solid #ddd;
            margin-bottom:5px;
        }

        .title{
            font-weight:bold;
        }

        /* SPACE UNTUK TTD */
        .ttd-space{
            margin-top:80px;
        }

        /* ADMIN LOKET POJOK KANAN BAWAH */
        .admin-bottom{
            width:100%;
            text-align:right;
            margin-top:40px;
        }

        .admin-box{
            display:inline-block;
            text-align:center;
            margin-right:20px;
        }

        .ttd-line{
            height:70px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <h2>LAPORAN TRANSAKSI BULANAN</h2>
        <p>PT POS INDONESIA (PERSERO)</p>
    </div>

    <!-- PERIODE -->
    <div class="info">
        <p>Periode: <b>{{ $bulan }}</b></p>
    </div>

    <!-- ADMIN INFO ATAS -->
    <div class="admin-top">
        <b>ADMIN LOKET</b><br>
        {{ $admin_nama ?? '-' }} | NIP: {{ $admin_nip ?? '-' }}
    </div>

    <!-- SUMMARY -->
    <div class="summary">

        <div class="box">
            <span class="title">Total Penerimaan:</span>
            Rp {{ number_format($total_penerimaan ?? 0,0,',','.') }}
        </div>

        <div class="box">
            <span class="title">Total Pengeluaran:</span>
            Rp {{ number_format($total_pengeluaran ?? 0,0,',','.') }}
        </div>

        <div class="box">
            <span class="title">Saldo:</span>
            Rp {{ number_format($saldo ?? 0,0,',','.') }}
        </div>

    </div>

    <!-- PENERIMAAN -->
    <h4>PENERIMAAN</h4>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Sumber</th>
            <th>Kategori</th>
            <th>Nominal</th>
        </tr>

        @foreach($penerimaan as $p)
        <tr>
            <td>{{ $p->tanggal }}</td>
            <td>{{ $p->sumber }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <!-- PENGELUARAN -->
    <h4>PENGELUARAN</h4>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Nominal</th>
        </tr>

        @foreach($pengeluaran as $p)
        <tr>
            <td>{{ $p->tanggal }}</td>
            <td>{{ $p->jenis }}</td>
            <td>{{ $p->kategori }}</td>
            <td>Rp {{ number_format($p->nominal,0,',','.') }}</td>
        </tr>
        @endforeach
    </table>

    <!-- SPACE UNTUK TTD -->
    <div class="ttd-space"></div>

    <!-- ADMIN LOKET POJOK KANAN BAWAH -->
    <div class="admin-bottom">
        <div class="admin-box">
            <b>ADMIN LOKET</b>

            <div class="ttd-line"></div>

            <div>{{ $admin_nama ?? '-' }}</div>
            <div>NIP: {{ $admin_nip ?? '-' }}</div>
        </div>
    </div>

</body>
</html>