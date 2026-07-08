<!DOCTYPE html>
<html>
<head>
    <title>REKAPOS Indonesia</title>

    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/favicon.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#fff4e8;
        }

        /* SIDEBAR */
        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg,#ff7a00,#ff4d00);
            position:fixed;
            color:white;
            padding:20px;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:30px;
        }

        .logo img{
            width:60px;
            height:60px;
            object-fit:contain;
        }

        .logo h4{
            margin:0;
            font-size:18px;
            font-weight:700;
        }

        .sidebar a{
            display:block;
            padding:12px;
            color:white;
            text-decoration:none;
            border-radius:8px;
            margin-bottom:5px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.2);
        }

        /* CONTENT */
        .content{
            margin-left:250px;
            padding:20px;
        }

        /* TOPBAR */
        .topbar{
            background:white;
            padding:15px;
            border-radius:12px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .search input{
            padding:8px;
            border:1px solid #ddd;
            border-radius:8px;
            width:300px;
        }

        .userbox{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .avatar{
            width:35px;
            height:35px;
            border-radius:50%;
            overflow:hidden;
            background:#ff4d00;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-weight:bold;
        }

        .avatar img{
            width:100%;
            height:100%;
            object-fit:cover;
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
@endphp

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <img src="{{ asset('logo.png') }}" alt="Logo">
        <h4>REKAPOS</h4>
    </div>

    <a href="{{ url('/') }}">Dashboard</a>
    <a href="{{ url('/transaksi') }}">Transaksi</a>
    <a href="{{ url('/penerimaan') }}">Penerimaan</a>
    <a href="{{ url('/pengeluaran') }}">Pengeluaran</a>
    <a href="{{ url('/laporan') }}">Laporan</a>

    <!-- MENU TAMBAHAN (CLOSING KAS) -->
    <a href="{{ url('/closing-kas') }}">Closing Kas</a>

    <div style="margin-top:40px;text-align:center;">
        <img src="{{ asset('logo.jpg') }}" style="width:90px;">
        <div style="font-size:12px;opacity:0.8;margin-top:8px;">
            Kantor Pos Indonesia
        </div>
    </div>

</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">

        

        <a href="{{ url('/profile') }}"
           style="text-decoration:none;color:black;display:flex;align-items:center;gap:10px;">

            <div class="avatar">

                @if($user && $user->photo)
                    <img src="{{ asset('uploads/'.$user->photo) }}">
                @else
                    {{ strtoupper(substr($user->name ?? 'A',0,1)) }}
                @endif

            </div>

            <div>
                <strong>{{ $user->name ?? 'Admin' }}</strong><br>
                <small>{{ $user->nip ?? 'NIP belum diisi' }}</small>
            </div>

        </a>

    </div>

    @yield('content')

</div>

</body>
</html>