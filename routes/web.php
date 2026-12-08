
<?php

/*
|--------------------------------------------------------------------------
| ROUTE WEB RUANGPKL
|--------------------------------------------------------------------------
|
| File ini berisi seluruh alamat halaman website RuangPKL.
|
| Route digunakan untuk menghubungkan URL dengan:
| 1. Controller
| 2. View (halaman Blade)
| 3. Data yang akan ditampilkan kepada pengguna
|
| Untuk sementara, beberapa route masih menggunakan data dummy
| karena struktur database belum selesai dibuat.
|
*/


// ==========================================================
// 1. IMPORT CONTROLLER DAN FACADE
// ==========================================================

// Digunakan untuk mengelola route Laravel.
use Illuminate\Support\Facades\Route;

// Controller untuk dashboard siswa.
use App\Http\Controllers\Student\DashboardController;


// ==========================================================
// 2. HALAMAN UTAMA WEBSITE
// ==========================================================

// URL: http://127.0.0.1:8000
// Menampilkan halaman utama website.
Route::get('/', function () {
    return view('dashboard');
});


// ==========================================================
// 3. DASHBOARD SISWA
// ==========================================================

// URL: /student/dashboard
// Menampilkan dashboard utama siswa.
//
// Controller: DashboardController
// Method: index
Route::get('/student/dashboard', [DashboardController::class, 'index'])
    ->name('student.dashboard');


// ==========================================================
// 4. HALAMAN FITUR UMUM (MOCKUP AWAL)
// ==========================================================

// Halaman informasi template laporan.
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


// Halaman informasi laporan siswa.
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


// Halaman informasi editor laporan.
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


// Halaman informasi preview laporan.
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


// Halaman informasi guru pembimbing.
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


// Halaman informasi dashboard guru.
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


// Halaman informasi dashboard admin.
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


// ==========================================================
// 5. MODUL LAPORAN SISWA
// ==========================================================


// ----------------------------------------------------------
// 5.1 DAFTAR LAPORAN
// ----------------------------------------------------------

// URL: /student/reports
// Menampilkan seluruh laporan milik siswa.
//
// Data masih menggunakan dummy.
// Nantinya data diambil dari tabel reports.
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


// ----------------------------------------------------------
// 5.2 PILIH TEMPLATE LAPORAN
// ----------------------------------------------------------

// URL: /student/reports/create
// Menampilkan daftar template yang dapat dipilih siswa.
//
// Data template masih dummy.
// Nantinya diambil dari tabel templates dan template_versions.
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


// ----------------------------------------------------------
// 5.3 FORM GENERATOR LAPORAN
// ----------------------------------------------------------

// URL: /student/reports/generate/{template}
// Menampilkan formulir berdasarkan template yang dipilih.
//
// Parameter {template} merupakan ID template.
// Nama template sementara diambil dari array dummy.
Route::get('/student/reports/generate/{template}', function ($template) {

    $templateNames = [
        1 => 'Template Laporan PKL SMK',
        2 => 'Template Laporan PKL Umum',
        3 => 'Template Laporan PKL Industri',
    ];

    // Jika ID template tidak tersedia, tampilkan halaman 404.
    if (!isset($templateNames[$template])) {
        abort(404);
    }

    return view('student.reports.generator', [
        'templateId' => $template,
        'templateName' => $templateNames[$template],
    ]);

})->name('student.reports.generate');


// ----------------------------------------------------------
// 5.4 EDITOR WYSIWYG LAPORAN
// ----------------------------------------------------------

// URL: /student/reports/editor
// Menampilkan halaman editor laporan PKL.
//
// Editor menggunakan TinyMCE.
// Penyimpanan sementara masih menggunakan localStorage browser.
Route::get('/student/reports/editor', function () {

    return view('student.reports.editor');

})->name('student.reports.editor');


// ----------------------------------------------------------
// 5.5 PREVIEW LAPORAN
// ----------------------------------------------------------

// URL: /student/reports/preview
// Menampilkan pratinjau hasil penyusunan laporan.
//
// Data preview sementara diambil dari localStorage browser.
Route::get('/student/reports/preview', function () {

    return view('student.reports.preview');

})->name('student.reports.preview');


// ==========================================================
// AKHIR ROUTE WEB RUANGPKL
// ==========================================================
//
// CATATAN PENGEMBANGAN:
//
// 1. Route laporan siswa masih menggunakan data dummy.
// 2. Route akan dihubungkan ke database setelah migration selesai.
// 3. Route nantinya dipindahkan ke controller masing-masing.
// 4. Akses halaman akan dilindungi middleware autentikasi dan role.
// 5. Route guru dan admin akan dikembangkan pada modul masing-masing.
//
// ==========================================================
