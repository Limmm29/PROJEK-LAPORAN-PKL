<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Controller Siswa
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\ReportController;
use App\Http\Controllers\Student\ReportGeneratorController;
use App\Http\Controllers\Student\ReportEditorController;
use App\Http\Controllers\Student\ReportAttachmentController;
use App\Http\Controllers\Student\ReportDownloadController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\LandingController;

// Controller Guru
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\ReportController as TeacherReportController;
use App\Http\Controllers\Teacher\CommentController as TeacherCommentController;
use App\Http\Controllers\Teacher\RevisionController as TeacherRevisionController;
use App\Http\Controllers\Teacher\ApprovalController as TeacherApprovalController;
use App\Http\Controllers\Teacher\NotificationController as TeacherNotificationController;
use App\Http\Controllers\Teacher\ReviewController;


// ==========================================
// AUTHENTICATION
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', [LandingController::class, 'index']);


// ==========================================
// HALAMAN MOCKUP UMUM
// ==========================================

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


// ==========================================
// DASHBOARD SISWA
// ==========================================

Route::middleware(['auth', 'role:student'])->group(function () {

    Route::get('/student/dashboard', [DashboardController::class, 'index'])
        ->name('student.dashboard');

});


// ==========================================
// MODUL LAPORAN SISWA
// ==========================================

Route::prefix('student/reports')
    ->name('student.reports.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {

        Route::get('/', [ReportController::class, 'index'])
            ->name('index');

        Route::get('/create', [ReportController::class, 'create'])
            ->name('create');

        Route::post('/', [ReportController::class, 'store'])
            ->name('store');

        Route::get('/generate/{versionId}', [ReportGeneratorController::class, 'show'])
            ->name('generate');

        Route::post('/generate/{versionId}/manual', [ReportGeneratorController::class, 'createManual'])
            ->name('generate.manual');
            
        Route::get('/{reportId}/attachments', [ReportAttachmentController::class, 'index'])
            ->name('attachments.index');

        Route::post('/{reportId}/attachments', [ReportAttachmentController::class, 'store'])
            ->name('attachments.store');

        Route::delete('/{reportId}/attachments/{attachmentId}', [ReportAttachmentController::class, 'destroy'])
            ->name('attachments.destroy');

        Route::get('/{id}/editor', [ReportEditorController::class, 'edit'])
            ->name('editor');

        Route::put('/{id}/editor', [ReportEditorController::class, 'update'])
            ->name('editor.update');

        Route::get('/{id}/preview', [ReportEditorController::class, 'preview'])
            ->name('preview');

        Route::get('/{id}', [ReportController::class, 'show'])
            ->name('show');

        // Balas komentar guru
        Route::post('/{id}/comments/{commentId}/reply', [
            ReportController::class,
            'replyComment'
        ])->name('comments.reply');

        // Tandai komentar sudah diperbaiki
        Route::patch('/{id}/comments/{commentId}/fixed', [
            ReportController::class,
            'markCommentFixed'
        ])->name('comments.fixed');

        Route::post('/{id}/submit', [ReportController::class, 'submit'])
            ->name('submit');

        Route::delete('/{id}', [ReportController::class, 'destroy'])
            ->name('destroy');

        Route::get('/{id}/download', [ReportDownloadController::class, 'download'])
            ->name('download');

        Route::get('/{id}/exports', [ReportDownloadController::class, 'history'])
            ->name('exports');

        Route::get('/{id}/exports/{exportId}/download', [
            ReportDownloadController::class,
            'downloadExport'
        ])->name('exports.download');

    });


// ==========================================
// MODUL ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Data siswa
    Route::get('/admin/students', [StudentController::class, 'index'])
        ->name('admin.students.index');

    Route::get('/admin/students/create', [StudentController::class, 'create'])
        ->name('admin.students.create');

    Route::post('/admin/students', [StudentController::class, 'store'])
        ->name('admin.students.store');

    Route::get('/admin/students/{id}/edit', [StudentController::class, 'edit'])
        ->name('admin.students.edit');

    Route::put('/admin/students/{id}', [StudentController::class, 'update'])
        ->name('admin.students.update');

    Route::delete('/admin/students/{id}', [StudentController::class, 'destroy'])
        ->name('admin.students.destroy');

    Route::get('/admin/students/archive', [StudentController::class, 'archive'])
        ->name('admin.students.archive');

    Route::patch('/admin/students/{id}/restore', [StudentController::class, 'restore'])
        ->name('admin.students.restore');

    Route::get('/admin/students/{id}', [StudentController::class, 'show'])
        ->name('admin.students.show');

    // Data guru
    Route::get('/admin/teachers', [TeacherController::class, 'index'])
        ->name('admin.teachers.index');

    Route::get('/admin/teachers/create', [TeacherController::class, 'create'])
        ->name('admin.teachers.create');

    Route::post('/admin/teachers', [TeacherController::class, 'store'])
        ->name('admin.teachers.store');

    Route::get('/admin/teachers/{id}/edit', [TeacherController::class, 'edit'])
        ->name('admin.teachers.edit');

    Route::put('/admin/teachers/{id}', [TeacherController::class, 'update'])
        ->name('admin.teachers.update');

    Route::get('/admin/teachers/archive', [TeacherController::class, 'archive'])
        ->name('admin.teachers.archive');

    Route::get('/admin/teachers/{id}', [TeacherController::class, 'show'])
        ->name('admin.teachers.show');

    Route::delete('/admin/teachers/{id}', [TeacherController::class, 'destroy'])
        ->name('admin.teachers.destroy');

    Route::patch('/admin/teachers/{id}/restore', [TeacherController::class, 'restore'])
        ->name('admin.teachers.restore');

    // Penugasan guru
    Route::get('/admin/assignments', [AssignmentController::class, 'index'])
        ->name('admin.assignments.index');

    // Form penugasan guru
    Route::get('/admin/assignments/create', [AssignmentController::class, 'create'])
        ->name('admin.assignments.create');

    // Simpan penugasan guru
    Route::post('/admin/assignments', [AssignmentController::class, 'store'])
        ->name('admin.assignments.store');

    // Riwayat penugasan guru untuk siswa tertentu
    Route::get('/admin/assignments/{studentId}/history', [AssignmentController::class, 'history'])
    ->name('admin.assignments.history');


    // Data Jurusan
    Route::get('/admin/departments', [DepartmentController::class, 'index'])
        ->name('admin.departments.index');

    Route::get('/admin/departments/create', [DepartmentController::class, 'create'])
        ->name('admin.departments.create');

    Route::post('/admin/departments', [DepartmentController::class, 'store'])
        ->name('admin.departments.store');

    Route::get('/admin/departments/{id}/edit', [DepartmentController::class, 'edit'])
        ->name('admin.departments.edit');

    Route::put('/admin/departments/{id}', [DepartmentController::class, 'update'])
        ->name('admin.departments.update');

    Route::delete('/admin/departments/{id}', [DepartmentController::class, 'destroy'])
        ->name('admin.departments.destroy');


    
    // Data Sekolah
    Route::get('/admin/school', [SchoolController::class, 'index'])
        ->name('admin.schools.index');

    Route::get('/admin/school/edit', [SchoolController::class, 'edit'])
        ->name('admin.schools.edit');

    Route::put('/admin/school', [SchoolController::class, 'update'])
        ->name('admin.schools.update');



    // Pengaturan Admin
    Route::get('/admin/settings', [SettingController::class, 'index'])
        ->name('admin.settings.index');

    Route::put('/admin/settings', [SettingController::class, 'update'])
        ->name('admin.settings.update');

    // Template Laporan
    Route::get('/admin/templates', [TemplateController::class, 'index'])
    ->name('admin.templates.index');

    // Form tambah template laporan
    Route::get('/admin/templates/create', [TemplateController::class, 'create'])
    ->name('admin.templates.create');

    // Simpan template Laporan baru
    Route::post('/admin/templates', [TemplateController::class, 'store'])
        ->name('admin.templates.store');

    // Detail template laporan
    Route::get('/admin/templates/{id}', [TemplateController::class, 'show'])
    ->name('admin.templates.show');

    // Form edit template laporan
    Route::get('/admin/templates/{id}/edit', [TemplateController::class, 'edit'])
    ->name('admin.templates.edit');

    // Update template laporan
    Route::put('/admin/templates/{id}', [TemplateController::class, 'update'])
        ->name('admin.templates.update');

    // Versi template laporan
    Route::get('/admin/templates/{id}/versions/create', [TemplateController::class, 'createVersion'])
    ->name('admin.templates.versions.create');

    // Simpan versi template laporan baru
    Route::post('/admin/templates/{id}/versions', [TemplateController::class, 'storeVersion'])
    ->name('admin.templates.versions.store');

    // Daftar bagian (sections) dari versi template laporan
    Route::get('/admin/templates/{id}/versions/{versionId}/sections', [TemplateController::class, 'sections'])
    ->name('admin.templates.versions.sections.index');

    // Form tambah bagian (section) baru untuk versi template laporan
    Route::get('/admin/templates/{id}/versions/{versionId}/sections/create', [TemplateController::class, 'createSection'])
    ->name('admin.templates.versions.sections.create');

    // Simpan bagian (section) baru untuk versi template laporan
    Route::post('/admin/templates/{id}/versions/{versionId}/sections', [TemplateController::class, 'storeSection'])
    ->name('admin.templates.versions.sections.store');

    // Form edit bagian (section) untuk versi template laporan
    Route::get('/admin/templates/{id}/versions/{versionId}/sections/{sectionId}/edit', [TemplateController::class, 'editSection'])
    ->name('admin.templates.versions.sections.edit');

    // Update bagian (section) untuk versi template
    Route::put('/admin/templates/{id}/versions/{versionId}/sections/{sectionId}', [TemplateController::class, 'updateSection'])
    ->name('admin.templates.versions.sections.update');

    // Hapus bagian (section) untuk versi template
    Route::delete('/admin/templates/{id}/versions/{versionId}/sections/{sectionId}', [TemplateController::class, 'destroySection'])
    ->name('admin.templates.versions.sections.destroy');

    // Daftar field dari versi template laporan
    Route::get('/admin/templates/{id}/versions/{versionId}/fields', [TemplateController::class, 'fields'])
    ->name('admin.templates.versions.fields.index');

    // Halaman form untuk menambahkan field pada versi template laporan
    Route::get('/admin/templates/{id}/versions/{versionId}/fields/create', [TemplateController::class, 'createField'])
    ->name('admin.templates.versions.fields.create');

    // Menampilkan form untuk mengedit field template
    Route::get('/admin/templates/{id}/versions/{versionId}/fields/{fieldId}/edit', [TemplateController::class, 'editField'])
        ->name('admin.templates.versions.fields.edit');

    // Menyimpan field baru pada versi template laporan
    Route::post('/admin/templates/{id}/versions/{versionId}/fields', [TemplateController::class, 'storeField'])
        ->name('admin.templates.versions.fields.store');

    // Memperbarui data field template
    Route::put('/admin/templates/{id}/versions/{versionId}/fields/{fieldId}', [TemplateController::class, 'updateField'])
        ->name('admin.templates.versions.fields.update');

    // Menghapus field dari versi template laporan
    Route::delete('/admin/templates/{id}/versions/{versionId}/fields/{fieldId}', [TemplateController::class, 'destroyField'])
        ->name('admin.templates.versions.fields.destroy');

    // Mempublikasikan versi template Laporan
    Route::post('/admin/templates/{id}/versions/{versionId}/publish',
    [TemplateController::class, 'publishVersion']
)->name('admin.templates.versions.publish');
});


// ==========================================
// MODUL GURU
// ==========================================

Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        Route::get('/dashboard', [
            TeacherDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/students', [
            TeacherStudentController::class,
            'index'
        ])->name('students.index');

        Route::get('/reports', [
            TeacherReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/reports/{id}', [
            TeacherReportController::class,
            'show'
        ])->name('reports.show');

        // Pemeriksaan laporan
        Route::post('/reports/{submissionId}/review', [
            ReviewController::class,
            'store'
        ])->name('reports.review');

        // Komentar pemeriksaan
        Route::post('/reports/{submissionId}/review/comments', [
            ReviewController::class,
            'comment'
        ])->name('reports.review.comments');

        Route::get('/comments', [
            TeacherCommentController::class,
            'index'
        ])->name('comments.index');

        Route::post('/comments', [
            TeacherCommentController::class,
            'store'
        ])->name('comments.store');

        Route::get('/revisions', [
            TeacherRevisionController::class,
            'index'
        ])->name('revisions.index');

        Route::get('/approvals', [
            TeacherApprovalController::class,
            'index'
        ])->name('approvals.index');

        Route::get('/notifications', [
            TeacherNotificationController::class,
            'index'
        ])->name('notifications.index');

        Route::patch('/notifications/{id}/read', [
            TeacherNotificationController::class,
            'markAsRead'
        ])->name('notifications.read');

        Route::patch('/notifications/read-all', [
            TeacherNotificationController::class,
            'markAllAsRead'
        ])->name('notifications.read-all');

    });
