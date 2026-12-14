
@php
    $student = $report->student;
    $school = $report->school;

    $defaultContent = $section->content ?? '';

    $chapterCodes = ['BAB_I', 'BAB_II', 'BAB_III'];

    $isChapter = in_array($section->section_code, $chapterCodes);

    $titlesAlreadyIncluded = false;

    if ($isChapter) {
        $combinedContent = '
            <h2 style="text-align:center; font-weight:bold;">'
            . e(mb_strtoupper($section->section_title, 'UTF-8')) .
            '</h2><br>';

        foreach ($section->children->sortBy('sequence_number') as $child) {
            $content = $child->content ?? '';

            $combinedContent .=
                '<div data-report-section-id="' . $child->id . '">' .
                '<h3>' . e(mb_strtoupper($child->section_title, 'UTF-8')) . '</h3>' .
                $content .
                '</div>';
        }

        $defaultContent = $combinedContent;
    } else {
        if ($section->section_code === 'COVER' && !$defaultContent) {
            $defaultContent = '
                <div style="text-align:center;">
                    <h2>LAPORAN PRAKTIK KERJA LAPANGAN</h2>
                    <h3>' . e($report->report_title) . '</h3>
                    <p>DI ' . e($report->company_name) . '</p>
                    <br><br>
                    <p>Disusun oleh:</p>
                    <h3>' . e($student->full_name) . '</h3>
                    <p>NISN: ' . e($student->nisn) . '</p>
                    <p>Kelas: ' . e($student->class_name) . '</p>
                    <p>Program Keahlian: ' . e($student->major) . '</p>
                    <br><br>
                    <h3>' . e($school->school_name) . '</h3>
                    <p>TAHUN AJARAN ' . e($report->school_year) . '</p>
                </div>';
        }

        if ($section->section_code === 'IDENTITAS_SISWA' && !$defaultContent) {
            $defaultContent = '
                <p>Nama Lengkap: ' . e($student->full_name) . '</p>
                <p>NISN: ' . e($student->nisn) . '</p>
                <p>Kelas: ' . e($student->class_name) . '</p>
                <p>Program Keahlian: ' . e($student->major) . '</p>
                <p>Nama Sekolah: ' . e($school->school_name) . '</p>';
        }

        if ($section->section_code === 'APPROVAL' && !$defaultContent) {
            $defaultContent = '
                <p>Laporan Praktik Kerja Lapangan ini disusun oleh:</p>
                <p>Nama: ' . e($student->full_name) . '</p>
                <p>NISN: ' . e($student->nisn) . '</p>
                <p>Tempat PKL: ' . e($report->company_name) . '</p>
                <p>Telah diperiksa dan disahkan oleh:</p>
                <br>
                <p>Pembimbing Sekolah: ................................</p>
                <p>Pembimbing Instansi: ................................</p>
                <p>Kepala Sekolah: ................................</p>';
        }

        if ($section->section_code === 'TOC' && !$defaultContent) {
            $defaultContent = '
                <p>Silakan susun daftar isi laporan di sini.</p>';
        }
    }

    $hasHeading = preg_match(
        '/<(h1|h2|h3|h4|h5)\b/i',
        $defaultContent
    );

    if (!$hasHeading) {
        $defaultContent =
            '<h2 style="text-align:center; font-weight:bold;">'
            . e(mb_strtoupper($section->section_title, 'UTF-8'))
            . '</h2><br>' . $defaultContent;
    }
@endphp

<div class="mb-4 editor-section">

    <textarea
        id="{{ $isChapter ? 'editor_chapter_' . $section->id : 'editor_section_' . $section->id }}"
        name="{{ $isChapter ? 'chapters[' . $section->id . ']' : 'sections[' . $section->id . ']' }}"
        class="form-control wysiwyg"
    >{{ $defaultContent }}</textarea>

</div>
