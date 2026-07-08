<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>REKAPOS - Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI;
}

body{
    height:100vh;
    display:flex;
    overflow:hidden;
}

/* ================= LEFT ================= */
.left{
    width:60%;
    position:relative;
    padding:50px;
    color:white;

    background:
        linear-gradient(
            135deg,
            rgba(255, 90, 31, 0.75),
            rgba(255, 138, 0, 0.65)
        ),
        url("{{ asset('images/pos.png') }}");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;

    display:flex;
    flex-direction:column;
    justify-content:flex-start;

    animation: slideLeft 2s ease;
}

/* overlay */
.left::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.10);
    z-index:0;
}

.left *{
    position:relative;
    z-index:2;
}

.left h1{
    font-size:22px;
    font-weight:700;
    animation: fadeUp 2.2s ease;
}

.left p{
    margin-top:20px;
    font-size:14px;
    max-width:420px;
    line-height:1.6;
    opacity:0.95;
    animation: fadeUp 2.5s ease;
}

/* ================= RIGHT ================= */
.right{
    width:40%;
    display:flex;
    align-items:center;
    justify-content:center;
    background:white;

    animation: slideRight 2s ease;
}

.card{
    width:80%;
    max-width:380px;

    animation: fadeIn 2.5s ease;
}

.title{
    font-size:32px;
    font-weight:800;
    color:#ff5a1f;
    animation: fadeUp 2s ease;
}

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border:1px solid #ddd;
    border-radius:8px;
    transition:0.4s ease;
}

input:focus{
    border-color:#ff5a1f;
    transform:scale(1.01);
}

.btn{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:linear-gradient(135deg,#ff5a1f,#ff8a00);
    border:none;
    color:white;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    transition:0.4s ease;
}

.btn:hover{
    transform:scale(1.03);
}

/* ================= ANIMASI ================= */
@keyframes slideLeft{
    from{
        transform:translateX(-120px);
        opacity:0;
    }
    to{
        transform:translateX(0);
        opacity:1;
    }
}

@keyframes slideRight{
    from{
        transform:translateX(120px);
        opacity:0;
    }
    to{
        transform:translateX(0);
        opacity:1;
    }
}

@keyframes fadeUp{
    from{
        transform:translateY(25px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:scale(0.97);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

</style>
</head>

<body>

<!-- LEFT SIDE -->
<div class="left">

    <h1>PT POS INDONESIA</h1>

    <p>
        Rekapitulasi, arsip, dan pengelolaan laporan transaksi harian
        yang akurat, aman, dan terintegrasi.
    </p>

</div>

<!-- RIGHT SIDE -->
<div class="right">

    <div class="card">

        <div class="title">REKAPOS</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit">Masuk</button>
        </form>

    </div>

</div>

</body>
</html>