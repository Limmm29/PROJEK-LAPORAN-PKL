
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Template Laporan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('student.reports.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            ← Kembali ke Daftar Laporan
        </a>

        <h2 class="fw-bold">Pilih Template Laporan PKL</h2>
        <p class="text-muted">
            Pilih template yang sesuai dengan pedoman laporan PKL sekolahmu.
        </p>
    </div>

    <div class="alert alert-info border-0">
        <strong>Informasi:</strong>
        Template publik dapat digunakan lintas sekolah, sedangkan template privat hanya tersedia untuk sekolah pemiliknya.
    </div>

    <div class="row g-4">

        @forelse ($templates as $template)

            @php
                $version = $template->versions->first();
            @endphp

            @if ($version)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">

                            <div class="mb-3">
                                @if ($template->is_public)
                                    <span class="badge bg-success">Template Publik</span>
                                @else
                                    <span class="badge bg-primary">Template Sekolah</span>
                                @endif
                            </div>

                            <h5 class="fw-bold">
                                {{ $template->template_name }}
                            </h5>

                            <p class="text-muted small">
                                {{ $template->description ?? 'Tidak ada deskripsi template.' }}
                            </p>

                            <div class="small mb-3">
                                <div class="mb-2">
                                    <strong>Sekolah:</strong>
                                    {{ $template->school?->school_name ?? 'Template Publik' }}
                                </div>

                                <div>
                                    <strong>Versi:</strong>
                                    {{ $version->version_number }}
                                </div>
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('student.reports.generate', $version->id) }}"
                                   class="btn btn-primary w-100">
                                    Gunakan Template
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h5 class="fw-bold">Belum Ada Template</h5>
                        <p class="text-muted mb-0">
                            Belum tersedia template laporan PKL yang dapat digunakan.
                        </p>
                    </div>
                </div>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
