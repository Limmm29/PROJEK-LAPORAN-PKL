
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #142d4e;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: #dce6f2;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #285889;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

@include('admin.partials.sidebar')

<div class="main-content">
    <h3 class="fw-bold mb-1">Pengaturan Sistem</h3>
    <p class="text-muted mb-4">Kelola konfigurasi aplikasi RuangPKL.</p>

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
                        </div>
                    @endforeach
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary">
                Simpan Pengaturan
            </button>
        </form>
    @endif
</div>

</body>
</html>
