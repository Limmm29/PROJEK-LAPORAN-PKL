<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | RuangPKL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --gold: #e7b86c;
            --text: #64748b;
            --white: #ffffff;
            --border: #dce5ef;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f8fbff, #edf4fc, #dceafa);
            color: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 12px;
        }

        .brand h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand p {
            color: var(--text);
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 5px;
            font-weight: 600;
        }

        .login-card {
            background: var(--white);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 12px 35px rgba(20, 45, 78, 0.09);
        }

        .card-header {
            margin-bottom: 28px;
        }

        .card-header h2 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .card-header p {
            color: var(--text);
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--navy);
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: var(--navy);
            background: white;
            transition: 0.2s;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 91, 153, 0.1);
        }

        .form-control::placeholder {
            color: #a0acbb;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            cursor: pointer;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
        }

        .toggle-password:hover {
            color: var(--blue);
        }

        .toggle-password svg {
            width: 19px;
            height: 19px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
        }

        .remember-row input {
            width: 15px;
            height: 15px;
            accent-color: var(--blue);
            cursor: pointer;
        }

        .remember-row label {
            margin: 0;
            color: var(--text);
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            border: none;
            background: var(--navy);
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: var(--blue);
            transform: translateY(-1px);
        }

        .alert-success {
            background: #eaf7ef;
            color: #267647;
            padding: 13px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff0f0;
            color: #c03939;
            padding: 13px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .register-text {
            text-align: center;
            color: var(--text);
            font-size: 12px;
            margin-top: 25px;
            line-height: 1.8;
        }

        .register-text a {
            color: var(--blue);
            font-weight: 800;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .login-card {
                padding: 27px 21px;
            }

            .card-header h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="brand">
        <div class="brand-icon">🎓</div>
        <h1>RUANGPKL</h1>
        <p>PLATFORM LAPORAN DIGITAL</p>
    </div>

    <div class="login-card">

        <div class="card-header">
            <h2>Selamat Datang!</h2>
            <p>Masuk ke akun RuangPKL untuk melanjutkan pengelolaan laporan Praktik Kerja Lapangan.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="identity">NISN atau Email</label>

                <input
                    type="text"
                    name="identity"
                    id="identity"
                    class="form-control"
                    value="{{ old('identity') }}"
                    placeholder="Masukkan NISN atau email"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Lihat kata sandi"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="remember-row">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    id="remember"
                >

                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke RuangPKL
            </button>

        </form>

        <div class="register-text">
            Belum mempunyai akun?<br>
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');

        password.type = password.type === 'password'
            ? 'text'
            : 'password';
    }
</script>

</body>
</html>