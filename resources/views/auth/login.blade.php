
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #10152f, #253b70, #6755a4);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,.25);
        }

        .logo {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #253b70;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin: auto;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login {
            background: #253b70;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login:hover {
            background: #17294f;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="logo mb-3">PKL</div>

        <h4 class="fw-bold">Selamat Datang</h4>

        <p class="text-muted">
            Sistem Pembuatan Laporan Praktik Kerja Lapangan
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                NISN / Email
            </label>

            <input
                type="text"
                name="identity"
                class="form-control"
                value="{{ old('identity') }}"
                placeholder="Masukkan NISN atau email"
                required
                autofocus
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Password
            </label>

            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >

                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="togglePassword()"
                >
                    Lihat
                </button>
            </div>
        </div>

        <div class="form-check mb-3">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="form-check-input"
                id="remember"
            >

            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Masuk
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="mb-0 text-muted">
            Belum mempunyai akun?
        </p>

        <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">
            Daftar sekarang
        </a>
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
