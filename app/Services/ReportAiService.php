<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ReportAiService
{
    public function generateReport(
        array $information,
        array $templateStructure
    ): array {
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            throw new RuntimeException('API Key Gemini belum dikonfigurasi.');
        }

        if (empty($templateStructure)) {
            throw new RuntimeException('Struktur template laporan tidak ditemukan.');
        }

        $allowedSectionIds = [];
        $allowedFieldIds = [];

        $automaticSectionCodes = [
            'COVER',
            'IDENTITAS_SISWA',
            'APPROVAL',
            'TOC',
            'APPENDIX',
        ];

        $collectIds = function (array $sections) use (
            &$collectIds,
            &$allowedSectionIds,
            &$allowedFieldIds,
            $automaticSectionCodes
        ) {
            foreach ($sections as $section) {
                $sectionCode = strtoupper($section['code'] ?? '');

                $isAllowed = !empty($section['is_editable'])
                    && !in_array($sectionCode, $automaticSectionCodes, true);

                if ($isAllowed) {
                    $allowedSectionIds[] = (string) $section['id'];

                    foreach (($section['fields'] ?? []) as $field) {
                        if (!empty($field['is_active'])) {
                            $allowedFieldIds[] = (string) $field['id'];
                        }
                    }
                }

                $collectIds($section['children'] ?? []);
            }
        };

        $collectIds($templateStructure);

        $templateJson = json_encode(
            $templateStructure,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );

        $informationJson = json_encode(
            $information,
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
        );

        $prompt = <<<PROMPT
Kamu adalah asisten penyusun laporan Praktik Kerja Lapangan (PKL) siswa SMK.

INFORMASI SISWA:
{$informationJson}

STRUKTUR TEMPLATE RESMI DARI ADMIN:
{$templateJson}

TUGAS:
Buat isi laporan PKL berdasarkan informasi siswa dan struktur template yang diberikan.

ATURAN WAJIB:
1. Ikuti struktur template persis seperti yang diberikan.
2. Jangan membuat bagian, subbagian, atau kolom baru.
3. Gunakan ID bagian dan ID kolom yang tersedia. Jangan mengubah ID.
4. Perhatikan judul, deskripsi, jenis bagian, dan nama kolom.
5. Isi seluruh bagian yang dapat diedit dan memang membutuhkan uraian tulisan.
6. Jangan mengisi bagian sampul, identitas siswa, lembar pengesahan, daftar isi, atau lampiran dengan uraian karangan.
7. Bagian yang hanya berfungsi sebagai wadah atau pemisah tidak perlu diberi isi.
8. Jangan mengarang nama, alamat, tanggal, jumlah, jabatan, struktur organisasi, atau pengalaman.
9. Jika informasi untuk uraian teks tidak tersedia, tulis [Lengkapi informasi]. Untuk kolom tanggal, angka, pilihan, email, dan jenis input terstruktur lainnya, gunakan string kosong jika nilainya tidak tersedia. Jangan mengarang nilai.
10. Gunakan bahasa Indonesia formal dan sesuai tingkat penulisan siswa SMK.
11. Jangan menuliskan ulang judul bagian di dalam isi.
12. Jangan menggabungkan isi dari dua bagian yang berbeda.
13. Kolom pilihan (select) harus menggunakan salah satu pilihan yang tersedia.
14. Kolom tanggal, angka, dan jenis input lainnya harus mengikuti jenis kolomnya.
15. Jangan mengubah atau mengarang nilai untuk kolom identitas otomatis.
16. Isi kolom hanya jika kolom tersebut relevan dan memang dapat diisi berdasarkan informasi yang tersedia.

FORMAT JAWABAN:
Kembalikan hanya JSON valid dengan struktur berikut:

{
    "sections": [
        {
            "id": "ID_TEMPLATE_SECTION",
            "content": "Isi bagian"
        }
    ],
    "fields": [
        {
            "id": "ID_TEMPLATE_FIELD",
            "value": "Nilai kolom"
        }
    ]
}

KETENTUAN FORMAT:
- Gunakan ID asli dari template.
- Setiap bagian dan kolom hanya boleh muncul satu kali.
- Semua nilai content dan value harus berupa string.
- Jika bagian tidak membutuhkan uraian, gunakan content kosong.
- Jangan sertakan Markdown atau penjelasan di luar JSON.
PROMPT;

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent';

        $response = null;

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
            ])->timeout(120)->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'temperature' => 0.4,
                ],
            ]);

            if ($response->successful()) {
                break;
            }

            if (!in_array($response->status(), [429, 500, 502, 503, 504])) {
                break;
            }

            if ($attempt < 3) {
                sleep($attempt * 3);
            }
        }

        if (!$response || $response->failed()) {
            throw new RuntimeException(
                'Gemini belum dapat membuat laporan setelah 3 percobaan. Silakan coba kembali.'
            );
        }

        $generatedText = $response->json(
            'candidates.0.content.parts.0.text'
        );

        $result = json_decode($generatedText ?? '', true);

        if (
            !is_array($result) ||
            !isset($result['sections']) ||
            !is_array($result['sections']) ||
            !isset($result['fields']) ||
            !is_array($result['fields'])
        ) {
            throw new RuntimeException('Format hasil laporan AI tidak valid.');
        }

        $sections = [];
        $usedSectionIds = [];

        foreach ($result['sections'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['id']) ||
                !isset($item['content']) ||
                !is_string($item['content'])
            ) {
                continue;
            }

            $id = (string) $item['id'];

            if (
                !in_array($id, $allowedSectionIds, true) ||
                in_array($id, $usedSectionIds, true)
            ) {
                continue;
            }

            $sections[] = [
                'id' => $id,
                'content' => $item['content'],
            ];

            $usedSectionIds[] = $id;
        }

        $fields = [];
        $usedFieldIds = [];

        foreach ($result['fields'] as $item) {
            if (
                !is_array($item) ||
                !isset($item['id']) ||
                !array_key_exists('value', $item) ||
                !is_string($item['value'])
            ) {
                continue;
            }

            $id = (string) $item['id'];

            if (
                !in_array($id, $allowedFieldIds, true) ||
                in_array($id, $usedFieldIds, true)
            ) {
                continue;
            }

            $fields[] = [
                'id' => $id,
                'value' => $item['value'],
            ];

            $usedFieldIds[] = $id;
        }

        return [
            'sections' => $sections,
            'fields' => $fields,
        ];
    }
}
