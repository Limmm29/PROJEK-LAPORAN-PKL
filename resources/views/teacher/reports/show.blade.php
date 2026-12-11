<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            color: #263445;
        }

        .navbar {
            background: #142d4e;
            padding: 16px 30px;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .container-main {
            max-width: 1050px;
            margin: 35px auto;
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(20, 45, 78, .06);
            margin-bottom: 22px;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #edf0f5;
            padding: 18px 22px;
            font-weight: bold;
            color: #142d4e;
        }

        .card-body {
            padding: 22px;
        }

        .label {
            color: #718096;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .value {
            font-weight: 600;
            color: #263445;
        }

        .section-content {
            line-height: 1.8;
            white-space: pre-wrap;
        }

        .btn-back {
            background: #142d4e;
            color: white;
            border-radius: 8px;
            padding: 9px 18px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #285889;
            color: white;
        }

        .section-item {
            padding: 18px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .section-item:last-child {
            border-bottom: none;
        }

        .btn-primary {
            background: #142d4e;
            border-color: #142d4e;
        }

        .btn-primary:hover {
            background: #285889;
            border-color: #285889;
        }

        .review-item {
            border-left: 3px solid #285889;
            padding: 12px 18px;
            margin-bottom: 18px;
            background: #f8fafd;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <span class="navbar-brand">RuangPKL | Detail Laporan</span>
</nav>

<div class="container-main px-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Laporan PKL</h4>
            <p class="text-secondary mb-0">
                Periksa informasi dan isi laporan siswa.
            </p>
        </div>

        <a href="{{ route('teacher.reports.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    {{-- Pesan Berhasil dan Error --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Laporan --}}
    <div class="card">
        <div class="card-header">Informasi Laporan</div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="label">Judul Laporan</div>
                    <div class="value">
                        {{ $submission->report->report_title ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label">Nomor Pengiriman</div>
                    <div class="value">
                        {{ $submission->submission_number }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label">Nama Siswa</div>
                    <div class="value">
                        {{ $submission->submitter->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label">Tanggal Pengiriman</div>
                    <div class="value">
                        {{ $submission->submitted_at?->format('d M Y H:i') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label">Status Laporan</div>
                    <div class="value">
                        {{ ucfirst(str_replace('_', ' ', $submission->status)) }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Isi Laporan --}}
    <div class="card">
        <div class="card-header">Isi Laporan</div>

        <div class="card-body">

            @forelse ($submission->report->sections ?? [] as $section)

                <div class="section-item">
                    <h6 class="fw-bold text-primary">
                        {{ $section->section_title }}
                    </h6>

                    <div class="section-content">
                        {!! $section->content !!}
                    </div>

                    @foreach ($section->children as $child)
                        <div class="mt-3 ms-3">
                            <h6 class="fw-semibold">
                                {{ $child->section_title }}
                            </h6>

                            <div class="section-content">
                                {!! $child->content !!}
                            </div>
                        </div>
                    @endforeach
                </div>

            @empty
                <p class="text-secondary mb-0">
                    Isi laporan belum tersedia.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Catatan Pengiriman --}}
    <div class="card">
        <div class="card-header">Catatan dari Siswa</div>

        <div class="card-body">
            {{ $submission->student_note ?: 'Tidak ada catatan.' }}
        </div>
    </div>

    {{-- Form Pemeriksaan --}}
    <div class="card">
        <div class="card-header">Pemeriksaan Laporan</div>

        <div class="card-body">

            @if (in_array($submission->status, ['approved', 'rejected']))
                <div class="alert alert-info mb-0">
                    Laporan ini sudah mendapatkan keputusan akhir.
                </div>
            @else

                <form action="{{ route('teacher.reports.review', $submission->id) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Keputusan Pemeriksaan
                        </label>

                        <select name="decision" class="form-select" required>
                            <option value="">-- Pilih Keputusan --</option>
                            <option value="revision_requested">
                                Meminta Revisi
                            </option>
                            <option value="approved">
                                Menyetujui Laporan
                            </option>
                            <option value="rejected">
                                Menolak Laporan
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Catatan Umum Guru
                        </label>

                        <textarea name="general_comment"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan catatan pemeriksaan laporan..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Hasil Pemeriksaan
                    </button>

                </form>

            @endif

        </div>
    </div>

    {{-- Form Komentar --}}
    <div class="card">
        <div class="card-header">Komentar Guru</div>

        <div class="card-body">

            <form action="{{ route('teacher.reports.review.comments', $submission->id) }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Komentar
                    </label>

                    <select name="comment_type" class="form-select" required>
                        <option value="">-- Pilih Jenis Komentar --</option>
                        <option value="general">Komentar Umum</option>
                        <option value="correction">Koreksi</option>
                        <option value="suggestion">Saran Perbaikan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Isi Komentar
                    </label>

                    <textarea name="comment_content"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan komentar untuk siswa..."
                              required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Kirim Komentar
                </button>

            </form>

        </div>
    </div>

    {{-- Riwayat Pemeriksaan --}}
    <div class="card">
        <div class="card-header">Riwayat Pemeriksaan</div>

        <div class="card-body">

            @forelse ($submission->reviews()->with(['reviewer', 'comments.commenter'])->orderBy('review_number')->get() as $review)

                <div class="review-item">

                    <h6 class="fw-bold mb-2">
                        Pemeriksaan ke-{{ $review->review_number }}
                    </h6>

                    <p class="mb-1">
                        <strong>Guru:</strong>
                        {{ $review->reviewer->name ?? '-' }}
                    </p>

                    <p class="mb-1">
                        <strong>Keputusan:</strong>
                        {{ ucfirst(str_replace('_', ' ', $review->decision ?? 'Belum ada')) }}
                    </p>

                    <p class="mb-1">
                        <strong>Tanggal:</strong>
                        {{ $review->reviewed_at?->format('d M Y H:i') ?? '-' }}
                    </p>

                    <p class="mb-2">
                        <strong>Catatan:</strong>
                        {{ $review->general_comment ?: 'Tidak ada catatan.' }}
                    </p>

                    @foreach ($review->comments as $comment)
                        <div class="border-top pt-2 mt-2">
                            <strong>
                                {{ $comment->commenter->name ?? 'Pengguna' }}
                            </strong>

                            <small class="text-secondary">
                                ({{ $comment->comment_type }})
                            </small>

                            <p class="mb-0">
                                {{ $comment->comment_content }}
                            </p>
                        </div>
                    @endforeach

                </div>

            @empty
                <p class="text-secondary mb-0">
                    Belum ada riwayat pemeriksaan.
                </p>
            @endforelse

        </div>
    </div>

</div>

</body>
</html>
