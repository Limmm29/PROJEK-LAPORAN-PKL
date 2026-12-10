
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Laporan PKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 650px;
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="register-card">

    <div class="text-center mb-4">
        <h3 class="fw-bold">Buat Akun</h3>
        <p class="text-muted">Sistem Manajemen Laporan PKL</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Registrasi gagal!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Daftar Sebagai</label>
            <select name="role" id="role" class="form-select" required>
                <option value="">Pilih peran</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Siswa</option>
                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Guru</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sekolah</label>
            <select name="school_id" class="form-select" required>
                <option value="">Pilih sekolah</option>
                @foreach ($schools as $school)
                    <option value="{{ $school->id }}"
                        {{ old('school_id') == $school->id ? 'selected' : '' }}>
                        {{ $school->school_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="gender" class="form-select" required>
                <option value="">Pilih jenis kelamin</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div id="studentFields" style="display: none;">
            <hr>
            <h6 class="fw-bold mb-3">Data Siswa</h6>

            <div class="mb-3">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-control"
                       value="{{ old('nis') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">NISN</label>
                <input type="text" name="nisn" class="form-control"
                       value="{{ old('nisn') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <select name="class_name" class="form-select" required>
                    <option value="">Pilih Kelas</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="major" class="form-control"
                       value="{{ old('major') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="school_year" class="form-control"
                       placeholder="Contoh: 2026/2027"
                       value="{{ old('school_year') }}">
            </div>
        </div>

        <div id="teacherFields" style="display: none;">
            <hr>
            <h6 class="fw-bold mb-3">Data Guru</h6>

            <div class="mb-3">
                <label class="form-label">NIP (Opsional)</label>
                <input type="text" name="nip" class="form-control"
                       value="{{ old('nip') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            Daftar Sekarang
        </button>
    </form>

    <div class="text-center mt-3">
        <span class="text-muted">Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="text-decoration-none">Login</a>
    </div>

</div>

<script>
    const roleSelect = document.getElementById('role');
    const studentFields = document.getElementById('studentFields');
    const teacherFields = document.getElementById('teacherFields');

    function toggleFields() {
        const role = roleSelect.value;

        studentFields.style.display =
            role === 'student' ? 'block' : 'none';

        teacherFields.style.display =
            role === 'teacher' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields();
</script>

</body>
</html>
