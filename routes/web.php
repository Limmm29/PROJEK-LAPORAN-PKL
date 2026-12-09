
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;

Route::get('/student/dashboard', [DashboardController::class, 'index'])
    ->name('student.dashboard');

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/template', function () {
    return view('fitur', [
        'judul' => 'Template Laporan',
        'deskripsi' => 'Pilih format laporan PKL yang telah disediakan sekolah.',
        'fitur' => [
            'Template Laporan PKL',
            'Format Cover dan Halaman Pengesahan',
            'Struktur Bab dan Subbab',
            'Gunakan Template'
        ]
    ]);
});

Route::get('/laporan', function () {
    return view('fitur', [
        'judul' => 'Laporan Saya',
        'deskripsi' => 'Kelola dan pantau seluruh laporan PKL milikmu.',
        'fitur' => [
            'Laporan Praktik Kerja Lapangan',
            'Status: Sedang Dikerjakan',
            'Progres: 65%',
            'Lanjutkan Penyusunan'
        ]
    ]);
});

Route::get('/editor', function () {
    return view('fitur', [
        'judul' => 'Editor Laporan',
        'deskripsi' => 'Tulis dan sunting isi laporan PKL secara langsung.',
        'fitur' => [
            'Judul dan Subjudul',
            'Pengaturan Format Teks',
            'Isi Bab dan Subbab',
            'Simpan Draf'
        ]
    ]);
});

Route::get('/preview', function () {
    return view('fitur', [
        'judul' => 'Preview Laporan',
        'deskripsi' => 'Periksa tampilan laporan sebelum diekspor.',
        'fitur' => [
            'Pratinjau Cover',
            'Pratinjau Daftar Isi',
            'Pratinjau Isi Laporan',
            'Ekspor PDF'
        ]
    ]);
});

Route::get('/pembimbing', function () {
    return view('fitur', [
        'judul' => 'Guru Pembimbing',
        'deskripsi' => 'Informasi guru yang membimbing penyusunan laporanmu.',
        'fitur' => [
            'Nama: Ibu Siti Rahmawati',
            'Status Pembimbing: Aktif',
            'Riwayat Pemeriksaan',
            'Komentar dan Catatan'
        ]
    ]);
});

Route::get('/guru', function () {
    return view('fitur', [
        'judul' => 'Dashboard Guru',
        'deskripsi' => 'Kelola dan periksa laporan siswa bimbingan.',
        'fitur' => [
            'Daftar Siswa Bimbingan',
            'Laporan Menunggu Pemeriksaan',
            'Berikan Komentar dan Revisi',
            'Setujui Laporan'
        ]
    ]);
});

Route::get('/admin', function () {
    return view('fitur', [
        'judul' => 'Dashboard Admin',
        'deskripsi' => 'Kelola pengguna dan pengaturan sistem RuangPKL.',
        'fitur' => [
            'Manajemen Sekolah',
            'Manajemen Akun Siswa dan Guru',
            'Manajemen Template',
            'Pengaturan Sistem'
        ]
    ]);
});

Route::get('/student/reports', function () {
    $reports = [
        [
            'title' => 'Laporan PKL - PT Maju Jaya',
            'date' => '09 Desember 2026',
            'status' => 'Draft',
        ],
        [
            'title' => 'Laporan PKL - Contoh Kedua',
            'date' => '08 Desember 2026',
            'status' => 'Diajukan',
        ],
    ];

    return view('student.reports.index', compact('reports'));
})->name('student.reports.index');

Route::get('/student/reports/create', function () {

    $templates = [
        [
            'id' => 1,
            'name' => 'Template Laporan PKL SMK',
            'description' => 'Format laporan PKL lengkap dari halaman awal hingga lampiran.',
            'school' => 'Sekolah Sendiri',
            'type' => 'private',
            'structure' => 'BAB I - BAB V',
        ],
        [
            'id' => 2,
            'name' => 'Template Laporan PKL Umum',
            'description' => 'Template standar yang dapat digunakan lintas sekolah.',
            'school' => 'Template Publik',
            'type' => 'public',
            'structure' => 'BAB I - BAB V',
        ],
        [
            'id' => 3,
            'name' => 'Template Laporan PKL Industri',
            'description' => 'Format laporan untuk kegiatan praktik di dunia industri.',
            'school' => 'Template Publik',
            'type' => 'public',
            'structure' => 'BAB I - BAB V',
        ],
    ];

    return view('student.reports.create', compact('templates'));

})->name('student.reports.create');

Route::get('/student/reports/generate/{template}', function ($template) {

    $templateNames = [
        1 => 'Template Laporan PKL SMK',
        2 => 'Template Laporan PKL Umum',
        3 => 'Template Laporan PKL Industri',
    ];

    if (!isset($templateNames[$template])) {
        abort(404);
    }

    return view('student.reports.generator', [
        'templateId' => $template,
        'templateName' => $templateNames[$template],
    ]);

})->name('student.reports.generate');