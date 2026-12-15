
@php
    $student = $report->student;
    $school = $report->school;

    $defaultContent = $section->content ?? '';

    $isChapter = $section->children->isNotEmpty();

    $sectionTitle = mb_strtoupper(trim($section->section_title), 'UTF-8');

    $hasTitle = function ($content, $title) {
        $plainContent = html_entity_decode(
            strip_tags($content),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $plainContent = preg_replace('/\s+/u', ' ', trim($plainContent));

        return mb_stripos($plainContent, $title, 0, 'UTF-8') !== false;
    };

    // Mengganti placeholder dengan data sebenarnya.
    if ($section->section_code === 'COVER') {
        $placeholders = [
            '[NAMA SISWA]' => $student->full_name ?? '',
            '[NISN]' => $student->nisn ?? '',
            '[KELAS]' => $student->class_name ?? '',
            '[PROGRAM KEAHLIAN]' => $student->major ?? '',
            '[NAMA SEKOLAH]' => $school->school_name ?? '',
            '[NPSN]' => $school->npsn ?? '',
            '[TEMPAT PKL]' => $report->company_name ?? '',
            '[ALAMAT PKL]' => $report->company_address ?? '',
            '[JUDUL LAPORAN]' => $report->report_title ?? '',
            '[TAHUN AJARAN]' => $report->school_year ?? '',
        ];

        $defaultContent = str_replace(
            array_keys($placeholders),
            array_map(
                fn ($value) => e($value),
                array_values($placeholders)
            ),
            $defaultContent
        );
    }

    if ($isChapter) {
        $combinedContent = '';

        if (!$hasTitle($defaultContent, $sectionTitle)) {
            $combinedContent .=
                '<h2 style="text-align:center; font-weight:bold;">'
                . e($sectionTitle)
                . '</h2><br>';
        }

        $combinedContent .= $defaultContent;

        foreach ($section->children->sortBy('sequence_number') as $child) {
            $childContent = $child->content ?? '';
            $childTitle = mb_strtoupper(trim($child->section_title), 'UTF-8');

            $combinedContent .=
                '<div data-report-section-id="' . $child->id . '">';

            if (!$hasTitle($childContent, $childTitle)) {
                $combinedContent .=
                    '<h3>' . e($childTitle) . '</h3>';
            }

            $combinedContent .= $childContent . '</div>';
        }

        $defaultContent = $combinedContent;

    } else {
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

        // Sampul tidak diberi judul tambahan otomatis.
        if (
            $section->section_code !== 'COVER' &&
            !$hasTitle($defaultContent, $sectionTitle)
        ) {
            $defaultContent =
                '<h2 style="text-align:center; font-weight:bold;">'
                . e($sectionTitle)
                . '</h2><br>' . $defaultContent;
        }
    }
@endphp

<div class="mb-4 editor-section">
    <textarea
        id="{{ $isChapter ? 'editor_chapter_' . $section->id : 'editor_section_' . $section->id }}"
        name="{{ $isChapter ? 'chapters[' . $section->id . ']' : 'sections[' . $section->id . ']' }}"
        class="form-control wysiwyg"
    >{{ $defaultContent }}</textarea>
</div>
