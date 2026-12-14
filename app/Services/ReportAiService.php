<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ReportAiService
{
    public function generateReport(array $information): array
    {
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            throw new RuntimeException('API Key Gemini belum dikonfigurasi.');
        }

        $prompt = "
Kamu adalah asisten penyusun laporan PKL siswa SMK.

INFORMASI SISWA:
Bidang pekerjaan: " . ($information['job_field'] ?? '-') . "
Kegiatan: " . ($information['activities'] ?? '-') . "
Alat: " . ($information['tools'] ?? '-') . "
Hasil pekerjaan: " . ($information['results'] ?? '-') . "
Nama perusahaan: " . ($information['company_name'] ?? '-') . "
Alamat perusahaan: " . ($information['company_address'] ?? '-') . "
Tahun ajaran: " . ($information['school_year'] ?? '-') . "
Informasi tambahan: " . ($information['additional_info'] ?? '-') . "

TUGAS:
Buat isi laporan PKL dalam bahasa Indonesia formal.

Aturan:
1. Gunakan hanya informasi yang diberikan.
2. Jangan mengarang nama perusahaan, alamat, tanggal, jumlah, jabatan, atau pengalaman.
3. Jika informasi tidak tersedia, tulis [Lengkapi informasi].
4. Jangan menuliskan judul BAB atau judul subbagian di dalam isi.
5. Setiap properti hanya berisi isi paragraf, bukan judul.
6. Jangan menggabungkan isi beberapa subbagian.
7. Hindari mengulang kalimat yang sama.

Isi setiap bagian:
- preface: Kata Pengantar.
- bab_i_a: Latar belakang pelaksanaan PKL dan kaitannya dengan bidang pekerjaan.
- bab_i_b: Tujuan pelaksanaan PKL.
- bab_i_c: Manfaat PKL bagi siswa dan dunia kerja.
- bab_i_d: Waktu dan tempat PKL. Gunakan nama perusahaan, alamat, dan tahun ajaran yang tersedia. Jangan mengarang tanggal mulai atau selesai.
- bab_ii_a: Profil tempat PKL. Gunakan nama dan alamat perusahaan yang tersedia. Informasi profil lainnya yang tidak diketahui harus ditulis [Lengkapi informasi].
- bab_ii_b: Struktur organisasi tempat PKL. Jika tidak tersedia, tulis [Lengkapi informasi].
- bab_ii_c: Teori dasar yang berkaitan dengan bidang pekerjaan.
- bab_ii_d: Uraian kegiatan, alat yang digunakan, dan hasil pekerjaan berdasarkan informasi siswa.
- bab_iii_a: Kesimpulan berdasarkan kegiatan dan hasil pekerjaan.
- bab_iii_b: Saran yang relevan dengan pelaksanaan PKL.

Kembalikan hanya JSON valid dengan tepat 11 properti:
preface, bab_i_a, bab_i_b, bab_i_c, bab_i_d,
bab_ii_a, bab_ii_b, bab_ii_c, bab_ii_d,
bab_iii_a, bab_iii_b.
";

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
                'Gemini belum dapat membuat laporan setelah 3 percobaan. Silakan coba kembali beberapa saat lagi.'
            );
        }

        $generatedText = $response->json(
            'candidates.0.content.parts.0.text'
        );

        $result = json_decode($generatedText ?? '', true);

        $requiredKeys = [
            'preface',
            'bab_i_a',
            'bab_i_b',
            'bab_i_c',
            'bab_i_d',
            'bab_ii_a',
            'bab_ii_b',
            'bab_ii_c',
            'bab_ii_d',
            'bab_iii_a',
            'bab_iii_b',
        ];

        if (!is_array($result)) {
            throw new RuntimeException('Format hasil laporan AI tidak valid.');
        }

        foreach ($requiredKeys as $key) {
            if (!isset($result[$key]) || !is_string($result[$key])) {
                throw new RuntimeException('Hasil AI tidak lengkap pada bagian: ' . $key);
            }
        }

        return $result;
    }
}
