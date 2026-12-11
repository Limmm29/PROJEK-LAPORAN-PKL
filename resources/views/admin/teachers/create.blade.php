
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .form-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .form-label {
            font-weight: 600;
            color: #142d4e;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="fw-bold" style="color: #142d4e;">Tambah Guru</h3>
        <p class="text-muted">Masukkan data guru baru ke dalam sistem.</p>
    </div>

    <div class="card form-card p-4">

        <form action="{{ route('admin.teachers.store') }}" method="POST">
            @csrf

            <h5 class="fw-bold mb-3">Informasi Akun</h5>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <hr>

            <h5 class="fw-bold mb-3">Profil Guru</h5>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="full_name" class="form-control"
                       value="{{ old('full_name') }}" required>
                @error('full_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control"
                       value="{{ old('nip') }}">
                @error('nip')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-select" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="phone" class="form-control"
                       value="{{ old('phone') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="position" class="form-control"
                       value="{{ old('position') }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Jurusan / Bidang</label>
                <input type="text" name="department" class="form-control"
                       value="{{ old('department') }}">
            </div>

            <input type="hidden" name="school_id" value="{{ $school?->id }}">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Guru
                </button>

                <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
