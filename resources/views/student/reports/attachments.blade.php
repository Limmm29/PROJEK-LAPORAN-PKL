
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lampiran Laporan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <div class="mb-4">
        <a href="{{ route('student.reports.editor', $report->id) }}"
           class="btn btn-outline-secondary mb-3">
            ← Kembali ke Editor
        </a>

        <h3 class="fw-bold">Lampiran Laporan</h3>
        <p class="text-muted">{{ $report->report_title }}</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Unggah Lampiran</h5>

            <form action="{{ route('student.reports.attachments.store', $report->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih File</label>
                    <input type="file"
                           name="file"
                           class="form-control"
                           accept="{{ collect(explode(',', $allowedTypes))->map(fn($type) => '.' . trim($type))->implode(',') }}"
                           required>

                    <small class="text-muted">
                        Format {{ strtoupper(str_replace(',', ', ', $allowedTypes)) }}.Maksimal {{ $maxSize }} MB.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Lampiran</label>
                    <input type="text"
                           name="description"
                           class="form-control"
                           placeholder="Contoh: Foto kegiatan PKL">
                </div>

                <button type="submit" class="btn btn-primary">
                    Unggah Lampiran
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Lampiran</h5>

            @forelse($attachments as $attachment)
                <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">

                    <div>
                        <div class="fw-semibold">
                            {{ $attachment->file_name }}
                        </div>

                        <small class="text-muted">
                            {{ $attachment->description ?: 'Tidak ada deskripsi' }}
                        </small>
                    </div>

                    <form action="{{ route('student.reports.attachments.destroy', [
                        $report->id,
                        $attachment->id
                    ]) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus lampiran ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            Hapus
                        </button>
                    </form>

                </div>
            @empty
                <p class="text-muted text-center mb-0">
                    Belum ada lampiran yang diunggah.
                </p>
            @endforelse

        </div>
    </div>

</div>

</body>
</html>
