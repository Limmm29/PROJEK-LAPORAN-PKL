<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | RuangPKL</title>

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
            padding: 40px 20px;
        }

        .container {
            max-width: 720px;
            margin: auto;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            background: var(--navy);
            color: var(--gold);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 12px;
        }

        .brand h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand p {
            color: var(--text);
            font-size: 12px;
            letter-spacing: 2px;
            margin-top: 5px;
            font-weight: 600;
        }

        .card {
            background: var(--white);
            border-radius: 20px;
            padding: 35px;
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

        .section-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--blue);
            margin: 28px 0 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--navy);
        }

        .required {
            color: #dc5555;
        }

        input, select {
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

        input:focus, select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 91, 153, 0.1);
        }

        input::placeholder {
            color: #a0acbb;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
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

        .btn-register {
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
            margin-top: 12px;
            transition: 0.2s;
        }

        .btn-register:hover {
            background: var(--blue);
            transform: translateY(-1px);
        }

        .login-text {
            text-align: center;
            color: var(--text);
            font-size: 12px;
            margin-top: 22px;
        }

        .login-text a {
            color: var(--blue);
            font-weight: 800;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #dc5555;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert-error {
            background: #fff0f0;
            color: #c03939;
            padding: 13px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .role-info {
            background: var(--light-blue);
            border-radius: 10px;
            padding: 12px 14px;
            color: var(--blue);
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 14px;
            }

            .card {
                padding: 24px 19px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card-header h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand">
        <div class="brand-icon">🎓</div>
        <h1>RUANGPKL</h1>
        <p>PLATFORM LAPORAN DIGITAL</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Buat Akun Baru</h2>
            <p>Lengkapi informasi berikut untuk membuat akun dan mulai menggunakan platform RuangPKL.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Pendaftaran belum berhasil.</strong>
                <ul style="padding-left: 18px; margin-top: 6px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="section-title">Jenis Akun</div>

            <div class="form-group">
                <label for="role">Daftar Sebagai <span class="required">*</span></label>
                <select name="role" id="role" required>
                    <option value="student" {{ old('role', 'student') == 'student' ? 'selected' : '' }}>
                        Siswa
                    </option>
                    <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>
                        Guru Pembimbing
                    </option>
                </select>
                @error('role')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="role-info" id="roleInfo">
                Silakan lengkapi data siswa untuk membuat akun RuangPKL.
            </div>

            <div class="section-title">Informasi Akun</div>

            <div class="form-group">
                <label for="name">Nama Lengkap <span class="required">*</span></label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email <span class="required">*</span></label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com" required>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="school_id">Asal Sekolah <span class="required">*</span></label>
                <select name="school_id" id="school_id" required>
                    <option value="">Pilih sekolah</option>
                    @foreach ($schools as $school)
                        <option value="{{ $school->id }}"
                            {{ old('school_id') == $school->id ? 'selected' : '' }}>
                            {{ $school->school_name }}
                        </option>
                    @endforeach
                </select>
                @error('school_id')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="section-title">Informasi Pribadi</div>

            <div class="form-group">
                <label for="gender">Jenis Kelamin <span class="required">*</span></label>
                <select name="gender" id="gender" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('gender')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div id="studentFields">

                <div class="section-title">Informasi Siswa</div>

                <div class="form-group">
                    <label for="nis">NIS <span class="required">*</span></label>
                    <input type="text" id="nis" name="nis"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS">
                    @error('nis')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nisn">NISN <span class="required">*</span></label>
                    <input type="text" id="nisn" name="nisn"
                        value="{{ old('nisn') }}"
                        placeholder="Masukkan NISN">
                    @error('nisn')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="class_name">Kelas <span class="required">*</span></label>
                        <select name="class_name" id="class_name">
                            <option value="">Pilih kelas</option>
                            <option value="X" {{ old('class_name') == 'X' ? 'selected' : '' }}>X</option>
                            <option value="XI" {{ old('class_name') == 'XI' ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ old('class_name') == 'XII' ? 'selected' : '' }}>XII</option>
                        </select>
                        @error('class_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="major">Jurusan <span class="required">*</span></label>
                        <select name="major" id="major">
                            <option value="">Pilih jurusan</option>
                            <option value="Manajemen Perkantoran dan Layanan Bisnis"
                                {{ old('major') == 'Manajemen Perkantoran dan Layanan Bisnis' ? 'selected' : '' }}>
                                Manajemen Perkantoran dan Layanan Bisnis
                            </option>
                            <option value="Teknik Kendaraan Ringan"
                                {{ old('major') == 'Teknik Kendaraan Ringan' ? 'selected' : '' }}>
                                Teknik Kendaraan Ringan
                            </option>
                        </select>
                        @error('major')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-group">
                    <label for="school_year">Tahun Ajaran <span class="required">*</span></label>
                    <input type="text" id="school_year" name="school_year"
                        value="{{ old('school_year') }}"
                        placeholder="Contoh: 2026/2027">
                    @error('school_year')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div id="teacherFields" hidden>

                <div class="section-title">Informasi Guru</div>

                <div class="form-group">
                    <label for="nip">NIP (Opsional)</label>
                    <input type="text" id="nip" name="nip"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP jika tersedia">
                    @error('nip')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="role-info">
                    Akun guru akan menunggu aktivasi administrator sebelum dapat digunakan untuk login.
                </div>

            </div>

            <div class="section-title">Keamanan Akun</div>

            <div class="form-group">
                <label for="password">Kata Sandi <span class="required">*</span></label>

                <div class="password-wrapper">
                    <input type="password" id="password" name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8" required>

                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Lihat kata sandi">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Kata Sandi <span class="required">*</span>
                </label>

                <div class="password-wrapper">
                    <input type="password" id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang kata sandi" required>

                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Lihat kata sandi">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-register">
                Buat Akun Sekarang
            </button>

            <div class="login-text">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>

        </form>
    </div>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const studentFields = document.getElementById('studentFields');
    const teacherFields = document.getElementById('teacherFields');
    const roleInfo = document.getElementById('roleInfo');

    const studentInputs = studentFields.querySelectorAll('input, select');
    const teacherInputs = teacherFields.querySelectorAll('input, select');

    function updateRoleFields() {
        const isStudent = roleSelect.value === 'student';

        studentFields.hidden = !isStudent;
        teacherFields.hidden = isStudent;

        studentInputs.forEach(input => {
            input.required = isStudent;
            input.disabled = !isStudent;
        });

        teacherInputs.forEach(input => {
            input.required = false;
            input.disabled = isStudent;
        });

        roleInfo.textContent = isStudent
            ? 'Silakan lengkapi data siswa untuk membuat akun RuangPKL.'
            : 'Silakan lengkapi data guru. Akun guru akan menunggu aktivasi administrator.';
    }

    roleSelect.addEventListener('change', updateRoleFields);

    updateRoleFields();

    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.setAttribute('aria-label', 'Sembunyikan kata sandi');
        } else {
            input.type = 'password';
            button.setAttribute('aria-label', 'Lihat kata sandi');
        }
    }
</script>

</body>
</html>
