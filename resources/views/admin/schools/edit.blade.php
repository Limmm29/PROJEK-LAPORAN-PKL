
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #142d4e;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #285889;
            color: white;
            padding-left: 20px;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">
        @include('admin.partials.sidebar')

        <div class="col-md-9 col-lg-10 main-content">

            <h4 class="fw-bold mb-2">Edit Data Sekolah</h4>

            <p class="text-muted mb-4">
                Perbarui informasi profil sekolah.
            </p>

            <div class="card content-card p-3 p-md-4">

                <form action="{{ route('admin.schools.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Sekolah</label>
                        <input type="text" name="school_name"
                            class="form-control @error('school_name') is-invalid @enderror"
                            value="{{ old('school_name', $school->school_name) }}" required>
                        @error('school_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Sekolah</label>
                        <input type="text" name="school_code"
                            class="form-control @error('school_code') is-invalid @enderror"
                            value="{{ old('school_code', $school->school_code) }}">
                        @error('school_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NPSN</label>
                        <input type="text" name="npsn"
                            class="form-control"
                            value="{{ old('npsn', $school->npsn) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenjang Sekolah</label>
                        <input type="text" name="school_level"
                            class="form-control"
                            value="{{ old('school_level', $school->school_level) }}"
                            placeholder="Contoh: SMK">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $school->address) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone"
                            class="form-control"
                            value="{{ old('phone', $school->phone) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email', $school->email) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Website</label>
                        <input type="text" name="website"
                            class="form-control"
                            value="{{ old('website', $school->website) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kepala Sekolah</label>
                        <input type="text" name="principal_name"
                            class="form-control"
                            value="{{ old('principal_name', $school->principal_name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Logo Sekolah</label>

                        @if ($school->logo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $school->logo) }}"
                                    alt="Logo Sekolah"
                                    style="width: 100px; height: 100px; object-fit: contain;">
                            </div>
                        @endif

                        <input type="file" name="logo"
                            class="form-control @error('logo') is-invalid @enderror"
                            accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>

                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.schools.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
