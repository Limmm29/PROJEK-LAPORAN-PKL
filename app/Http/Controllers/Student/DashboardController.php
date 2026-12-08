<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Data sementara untuk tampilan dashboard
        $totalReports = 3;
        $draftReports = 1;
        $submittedReports = 1;
        $approvedReports = 1;

        $recentReports = [
            [
                'title' => 'Laporan PKL di PT Maju Jaya',
                'status' => 'Draft',
                'date' => '08 Desember 2026',
            ],
            [
                'title' => 'Laporan Kegiatan Minggu Pertama',
                'status' => 'Diajukan',
                'date' => '05 Desember 2026',
            ],
            [
                'title' => 'Laporan PKL Semester Ganjil',
                'status' => 'Disetujui',
                'date' => '01 Desember 2026',
            ],
        ];

        return view('student.dashboard', compact(
            'totalReports',
            'draftReports',
            'submittedReports',
            'approvedReports',
            'recentReports'
        ));
    }
}

