<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sekolah - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
        }

        body {
            margin: 0;
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
            margin-bottom: 25px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .section-title {
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .form-label {
            color: var(--navy);
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30,91,153,.12);
        }

        .logo-preview {
            width: 110px;
            height: 110px;
            object-fit: contain;
            padding: 8px;
            background: #f4f7fb;
            border: 1px solid #e5ebf2;
            border-radius: 10px;
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
            border-radius: 8px;
            padding: 9px 20px;
        }

        .btn-primary:hover {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-secondary {
            background: #e9eef5;
            color: var(--navy);
            border: none;
            border-radius: 8px;
            padding: 9px 20px;
        }

        .btn-secondary:hover {
            background: #dce5ef;
            color: var(--navy);
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar">
        <h4 class="fw-bold mb-1" style="color: #142d4e;">Edit Data Sekolah</h4>
        <p class="text-muted mb-0">Perbarui informasi profil sekolah RuangPKL.</p>
    </div>

    <div class="content-card p-4">

        <form action="{{ route('admin.schools.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h5 class="section-title">Informasi Sekolah</h5>

            <div class="mb-3">
                <label class="form-label">Nama Sekolah</label>
                <input type="text" name="school_name"
                    class="form-control @error('school_name') is-invalid @enderror"
                    value="{{ old('school_name', $school->school_name) }}" required>
                @error('school_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Sekolah</label>
                <input type="text" name="school_code"
                    class="form-control @error('school_code') is-invalid @enderror"
                    value="{{ old('school_code', $school->school_code) }}">
                @error('school_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">NPSN</label>
                <input type="text" name="npsn" class="form-control"
                    value="{{ old('npsn', $school->npsn) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Jenjang Sekolah</label>
                <input type="text" name="school_level" class="form-control"
                    value="{{ old('school_level', $school->school_level) }}"
                    placeholder="Contoh: SMK">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $school->address) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ old('phone', $school->phone) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', $school->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Website</label>
                <input type="text" name="website" class="form-control"
                    value="{{ old('website', $school->website) }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Kepala Sekolah</label>
                <input type="text" name="principal_name" class="form-control"
                    value="{{ old('principal_name', $school->principal_name) }}">
            </div>

            <hr class="my-4">

            <h5 class="section-title">Logo Sekolah</h5>

            <div class="mb-4">
                @if ($school->logo)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $school->logo) }}"
                            alt="Logo Sekolah" class="logo-preview">
                    </div>
                @endif

                <label class="form-label">Unggah Logo Baru</label>
                <input type="file" name="logo"
                    class="form-control @error('logo') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    Format JPG, JPEG, PNG. Maksimal 2 MB.
                </small>

                @error('logo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
