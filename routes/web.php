
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ReportController;
use App\Http\Controllers\Student\ReportGeneratorController;
use App\Http\Controllers\Student\ReportEditorController;
use App\Http\Controllers\Student\ReportAttachmentController;
use App\Http\Controllers\Student\ReportDownloadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Pendaftaran siswa dan guru
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// Halaman utama
Route::get('/', function () {
    return view('dashboard');
});

// Dashboard siswa
Route::middleware('auth')->group(function () {
    Route::get('/student/dashboard', [DashboardController::class, 'index'])
        ->name('student.dashboard');
});

// Halaman mockup umum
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
            'Status Laporan',
            'Progres Penyusunan',
            'Lanjutkan Penyusunan'
        ]
    ]);
});

Route::get('/editor', function () {
    return view('fitur', [
        'judul' => 'Editor Laporan',
        'deskripsi' => 'Tulis dan sunting isi laporan PKL secara langsung.',
        'fitur' => [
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
            'Informasi Guru Pembimbing',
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
            'Komentar dan Revisi',
            'Persetujuan Laporan'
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


// Modul laporan siswa
Route::prefix('student/reports')->name('student.reports.')->group(function () {

    Route::get('/', [ReportController::class, 'index'])->name('index');

    Route::get('/create', [ReportController::class, 'create'])->name('create');

    Route::post('/', [ReportController::class, 'store'])->name('store');

    Route::get('/generate/{versionId}', [ReportGeneratorController::class, 'show'])
        ->name('generate');

    Route::get('/{reportId}/attachments', [ReportAttachmentController::class, 'index'])
    ->name('attachments.index');

    Route::post('/{reportId}/attachments', [ReportAttachmentController::class, 'store'])
        ->name('attachments.store');

    Route::delete('/{reportId}/attachments/{attachmentId}', [ReportAttachmentController::class, 'destroy'])
        ->name('attachments.destroy');

    // Editor dan penyimpanan laporan
    Route::get('/{id}/editor', [ReportEditorController::class, 'edit'])
        ->name('editor');

    Route::put('/{id}/editor', [ReportEditorController::class, 'update'])
        ->name('editor.update');

    // Preview laporan
    Route::get('/{id}/preview', [ReportEditorController::class, 'preview'])
        ->name('preview');

    Route::get('/{id}', [ReportController::class, 'show'])
        ->name('show');

    Route::delete('/{id}', [ReportController::class, 'destroy'])
        ->name('destroy');

    // Download laporan PDF
    Route::get('/{id}/download', [ReportDownloadController::class, 'download'])
        ->name('download');
    
    // Riwayat ekspor PDF
    Route::get('/{id}/exports', [ReportDownloadController::class, 'history'])
        ->name('exports');
    
    Route::get('/{id}/exports/{exportId}/download', [
        ReportDownloadController::class,
        'downloadExport'
    ])->name('exports.download');
});

// Dashboard Admin
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Data Siswa Admin
    Route::get('/admin/students', [StudentController::class, 'index'])
        ->name('admin.students.index');

    // Form Tambah Siswa
    Route::get('/admin/students/create', [StudentController::class, 'create'])
        ->name('admin.students.create');

    // Proses Tambah Siswa
    Route::post('/admin/students', [StudentController::class, 'store'])
        ->name('admin.students.store');

    // Detail Siswa
    Route::get('/admin/students/{id}', [StudentController::class, 'show'])
        ->name('admin.students.show');
});