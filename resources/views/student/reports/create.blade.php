
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Template | RuangPKL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --blue: #1e5b99;
            --light-blue: #eaf2fb;
            --text: #64748b;
            --background: #f4f7fb;
        }

        body {
            background: var(--background);
            color: var(--navy);
            font-family: "Segoe UI", sans-serif;
        }

        .navbar {
            background: rgba(255,255,255,.97);
            padding: 14px 0;
            box-shadow: 0 4px 25px rgba(20,45,78,.07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--navy);
            font-size: 21px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        .brand small {
            display: block;
            color: #8293a8;
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .page-header {
            background: linear-gradient(120deg, #142d4e, #1e5b99);
            border-radius: 20px;
            padding: 35px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-top: 30px;
        }

        .page-header::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 35px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -45px;
            top: -90px;
        }

        .page-header p {
            color: #d5e4f5;
            margin-bottom: 0;
        }

        .section-title {
            font-weight: 800;
            color: var(--navy);
        }

        .template-card {
            background: white;
            border: 1px solid #e7edf5;
            border-radius: 17px;
            height: 100%;
            padding: 25px;
            transition: box-shadow .25s ease, border-color .25s ease;
            box-shadow: 0 5px 20px rgba(20,45,78,.04);
        }

        .template-card:hover {
            box-shadow: 0 12px 30px rgba(20,45,78,.10);
            border-color: #c7d9ed;
        }

        .template-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--light-blue);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .template-badge {
            display: inline-block;
            background: #eaf2fb;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 20px;
        }

        .template-description {
            color: var(--text);
            font-size: 13px;
            line-height: 1.7;
            min-height: 44px;
        }

        .template-info {
            background: #f7f9fc;
            border-radius: 11px;
            padding: 12px;
            font-size: 12px;
            color: var(--text);
        }

        .template-info strong {
            color: var(--navy);
        }

        /* Tombol utama */
        .btn-use {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 44px;
            padding: 11px 18px;
            background: var(--blue);
            color: #fff;
            border: 1px solid var(--blue);
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .2px;
            text-decoration: none;
            box-shadow: none;
            transition: all .2s ease;
        }

        .btn-use:hover {
            background: var(--navy);
            border-color: var(--navy);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Tombol navbar */
        .btn-report {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 18px;
            background: #fff;
            color: #38516d;
            border: 1px solid #dce4ed;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
        }

        .btn-report:hover {
            background: var(--light-blue);
            color: var(--blue);
            border-color: var(--blue);
        }

        /* Pilihan metode */
        .method-option {
            display: block;
            border: 1px solid #dce4ed;
            border-radius: 12px;
            padding: 18px;
            text-decoration: none;
            color: var(--navy);
            background: #fff;
            transition: all .2s ease;
        }

        .method-option:hover {
            background: var(--light-blue);
            border-color: var(--blue);
            color: var(--navy);
            transform: translateY(-2px);
        }

        .method-option small {
            color: var(--text);
        }
        
        .modal-content {
            box-shadow: 0 15px 50px rgba(20,45,78,.15);
        }

        .empty-state {
            background: white;
            border-radius: 17px;
            padding: 55px 20px;
            text-align: center;
            border: 1px solid #e7edf5;
        }

        footer {
            color: #8293a8;
            font-size: 12px;
            text-align: center;
            padding: 35px 0 20px;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 27px 22px;
            }

            .page-header h2 {
                font-size: 22px;
            }

            .template-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="brand" href="{{ route('student.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo RuangPKL">
            <span>
                RUANG<span style="color:#1e5b99;">PKL</span>
                <small>PLATFORM LAPORAN DIGITAL</small>
            </span>
        </a>

        <a href="{{ route('student.reports.index') }}"
            class="btn-report">
            Daftar Laporan
        </a>
    </div>
</nav>

<div class="container pb-4">

    <div class="page-header">
        <div style="position:relative; z-index:1;">
            <span class="badge bg-light text-primary mb-3">
                RUANGPKL SISWA
            </span>

            <h2 class="fw-bold mb-2">Pilih Template Laporan PKL</h2>

            <p>
                Mulai susun laporan PKL dengan format yang telah disediakan sekolah.
            </p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-5 mb-4 flex-wrap gap-2">
        <div>
            <h4 class="section-title mb-1">Template Tersedia</h4>
            <p class="text-muted small mb-0">
                Pilih salah satu template untuk mulai membuat laporan.
            </p>
        </div>

        <span class="template-badge">
            {{ $templates->count() }} Template
        </span>
    </div>

    <div class="row g-4">

        @forelse ($templates as $template)

            @php
                $version = $template->versions->first();
            @endphp

            @if ($version)
                <div class="col-md-6 col-lg-4">

                    <div class="template-card d-flex flex-column">

                        <div class="d-flex justify-content-between align-items-start">
                            <div class="template-icon">📄</div>
                            <span class="template-badge">Template Sekolah</span>
                        </div>

                        <h5 class="fw-bold mb-2">
                            {{ $template->template_name }}
                        </h5>

                        <p class="template-description">
                            {{ $template->description ?? 'Template resmi untuk penyusunan laporan Praktik Kerja Lapangan.' }}
                        </p>

                        <div class="template-info mb-4">
                            <div class="mb-2">
                                <strong>Sekolah</strong><br>
                                {{ $template->school?->school_name ?? 'SMK NEGERI 1 SUNGAI PINANG' }}
                            </div>

                            <div>
                                <strong>Versi Template</strong><br>
                                {{ $version->version_number }}
                            </div>
                        </div>

                        <div class="mt-auto">
                            <button type="button"
                                    class="btn btn-use w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#methodModal{{ $version->id }}">
                                Gunakan Template
                            </button>
                        </div>

                    </div>

                    {{-- Modal pilihan metode berada di luar kartu --}}
                    <div class="modal fade"
                         id="methodModal{{ $version->id }}"
                         tabindex="-1"
                         aria-labelledby="methodModalLabel{{ $version->id }}"
                         aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-4">

                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold"
                                        id="methodModalLabel{{ $version->id }}">
                                        Pilih Metode Penyusunan
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                </div>

                                <div class="modal-body p-4">

                                    <p class="text-muted small mb-3">
                                        Pilih cara yang ingin kamu gunakan untuk menyusun laporan PKL.
                                    </p>

                                    <a href="{{ route('student.reports.generate', $version->id) }}?method=ai"
                                       class="method-option mb-3">

                                        <div class="fw-bold">
                                            ✨ Generate dengan AI
                                        </div>

                                        <small class="d-block mt-1">
                                            Bantu susun draf laporan secara otomatis.
                                        </small>
                                    </a>

                                    <a href="{{ route('student.reports.generate', $version->id) }}?method=manual"
                                       class="method-option">

                                        <div class="fw-bold">
                                            📝 Isi Manual seperti Word
                                        </div>

                                        <small class="d-block mt-1">
                                            Tulis dan susun laporan sendiri.
                                        </small>
                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            @endif

        @empty

            <div class="col-12">
                <div class="empty-state">
                    <div style="font-size:45px;">📂</div>
                    <h5 class="fw-bold mt-3">Belum Ada Template</h5>
                    <p class="text-muted small mb-0">
                        Template laporan PKL belum tersedia.
                        Silakan hubungi admin sekolah.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <footer>
        © {{ date('Y') }} RuangPKL — SMK NEGERI 1 SUNGAI PINANG
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
