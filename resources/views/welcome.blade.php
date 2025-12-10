<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Ku</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background: #F8F4EC;
        }

        /* BAGIAN ATAS (WARNA PINK) */
        .header{
            width: 100%;
            background: #F8F4EC;
            padding: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .left-content h1{
            color: black;
            font-size: 48px;
            font-weight: 700;
        }

        .left-content p{
            color: black;
            font-size: 24px;
            margin-top: 8px;
        }

        .btn-group{
            margin-top: 40px;
            display: flex;
            gap: 25px;
        }

        .btn-box{
            padding: 18px 32px;
            background: linear-gradient(135deg, #FFB6C1, #F4978E);
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: 0.3s ease;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(255, 150, 150, 0.4);
        }

        .btn-box:hover{
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 12px 25px rgba(255, 120, 120, 0.45);
        }

        /* BAGIAN BAWAH */
        .bottom{
            width: 100%;
            overflow: hidden;
            background: transparent;
        }

        .bottom img{
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        /* RESPONSIVE */
        @media(max-width: 768px){
            .header{
                flex-direction: column;
                text-align: center;
            }

            .btn-group{
                justify-content: center;
            }

            .logo{
                margin-top: 30px;
            }
        }
    </style>

</head>
<body>

<div class="header">
    <div class="left-content">
        <h1>KANTIN KU</h1>
        <p>Sistem pemesanan makanan tanpa antre, lebih efisien</p>
        <p>Mulai Pesan Sekarang</p>

        <div class="btn-group">
            <!-- tombol login -->
            <a href="{{ route('login') }}" class="btn-box">Masuk</a>

            <!-- tombol register -->
            <a href="{{ route('register') }}" class="btn-box">Daftar</a>
        </div>
    </div>

    <div class="logo"></div>
</div>

</body>
</html>
