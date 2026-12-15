<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem - RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --background: #f4f7fb;
            --text: #263445;
        }

        body {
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
            padding: 25px;
            box-shadow: 0 3px 12px rgba(20,45,78,.05);
        }

        .content-card h5 {
            color: var(--navy);
        }

        .form-label {
            font-size: 13px;
            color: var(--text);
        }

        .form-control {
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
            padding: 10px 20px;
        }

        .btn-primary:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 18px 14px;
            }

            .topbar {
                padding: 16px;
            }

            .content-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main">

    <div class="topbar">
        <h4 class="fw-bold mb-1">Pengaturan Sistem</h4>
        <small class="text-muted">Kelola konfigurasi aplikasi RuangPKL</small>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($settings->isEmpty())

        <div class="content-card">
            <div class="text-center py-4">
                <h5 class="fw-bold">Belum Ada Pengaturan</h5>
                <p class="text-muted mb-0">
                    Data pengaturan sistem belum tersedia.
                </p>
            </div>
        </div>

    @else

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            @foreach($settings as $group => $items)
                <div class="content-card mb-4">

                    <h5 class="fw-bold mb-3">
                        {{ $group ?? 'Pengaturan Umum' }}
                    </h5>

                    @foreach($items as $setting)
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                {{ $setting->description ?: $setting->setting_key }}
                            </label>

                            <input
                                type="text"
                                name="settings[{{ $setting->setting_key }}]"
                                class="form-control"
                                value="{{ old('settings.'.$setting->setting_key, $setting->setting_value) }}"
                            >

                            @error('settings.'.$setting->setting_key)
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                    @endforeach

                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">
                Simpan Pengaturan
            </button>

        </form>

    @endif

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
