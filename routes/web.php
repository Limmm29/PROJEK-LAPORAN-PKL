
<?php

use Illuminate\Support\Facades\Route;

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
