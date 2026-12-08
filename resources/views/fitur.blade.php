
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }} - RuangPKL</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fb;
            color: #25243a;
        }

        header {
            background: #17172f;
            color: white;
            padding: 22px 7%;
        }

        header h2 span {
            color: #a78bfa;
        }

        main {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            color: #7058d8;
            text-decoration: none;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .welcome {
            background: linear-gradient(120deg, #6250d9, #8872ed);
            padding: 30px;
            border-radius: 16px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .welcome p {
            line-height: 1.7;
            font-size: 14px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #eeeef4;
        }

        .panel h3 {
            margin-bottom: 20px;
        }

        .item {
            padding: 18px;
            border: 1px solid #eeeef4;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .button {
            background: #7058d8;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            margin-top: 15px;
            cursor: pointer;
        }

        footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            padding: 30px;
        }
    </style>
</head>

<body>

<header>
    <h2>Ruang<span>PKL.</span></h2>
</header>

<main>

    <a href="/" class="back">← Kembali ke Dashboard</a>

    <section class="welcome">
        <h1>{{ $judul }}</h1>
        <p>{{ $deskripsi }}</p>
    </section>

    <section class="panel">
        <h3>Informasi Fitur</h3>

        @foreach ($fitur as $item)
            <div class="item">
                {{ $item }}
            </div>
        @endforeach

        <button class="button" onclick="alert('Fitur ini masih dalam tahap pengembangan.')">
            Coba Fitur
        </button>
    </section>

</main>

<footer>
    © 2026 RuangPKL. Sistem Pengelolaan Laporan PKL.
</footer>

</body>
</html>

