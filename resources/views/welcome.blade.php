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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* CARD UTAMA */
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            max-width: 900px;
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            overflow: hidden;
        }

        /* BAGIAN KIRI */
        .left-content {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-content h1{
            color: #000;
            font-size: 48px;
            font-weight: 700;
        }

        .left-content p{
            color: #000;
            font-size: 20px;
            margin-top: 8px;
        }

        .btn-group{
            margin-top: 30px;
            display: flex;
            gap: 20px;
        }

        .btn-box{
            padding: 16px 32px;
            background: linear-gradient(135deg, #FFB6C1, #F4978E);
            color: #fff;
            font-size: 18px;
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
            text-decoration: none;
        }

        .btn-box:hover{
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 12px 25px rgba(255, 120, 120, 0.45);
        }

        /* BAGIAN KANAN - LOGO */
        .logo {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #F8F4EC;
        }

        .logo img{
            max-width: 300px;
            width: 100%;
            height: auto;
        }

        /* RESPONSIVE */
        @media(max-width: 768px){
            .card {
                flex-direction: column;
                max-width: 95%;
            }

            .left-content {
                text-align: center;
                padding: 30px 20px;
            }

            .btn-group {
                justify-content: center;
            }

            .logo {
                padding: 20px;
            }

            .logo img {
                max-width: 250px;
            }
        }
    </style>

</head>
<body>

<div class="card">
    <!-- KIRI -->
    <div class="left-content">
        <h1>KANTIN KU</h1>
        <p>Sistem pemesanan makanan <br> tanpa antre, lebih efisien</p>
        <br>
        <p>Mulai Pesan Sekarang</p>

        <div class="btn-group">
            <a href="{{ route('login') }}" class="btn-box">Masuk</a>
            <a href="{{ route('register') }}" class="btn-box">Daftar</a>
        </div>
    </div>

    <!-- KANAN -->
    <div class="logo">
        <img src="{{ asset('logo.png') }}" alt="Kantin Ku Logo">
    </div>
</div>

</body>
</html>