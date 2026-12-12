<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'setting_key' => 'app_name',
                'setting_value' => 'RuangPKL',
                'setting_type' => 'string',
                'setting_group' => 'Umum',
                'description' => 'Nama aplikasi',
                'is_public' => true,
            ],
            [
                'setting_key' => 'app_description',
                'setting_value' => 'Sistem Pengelolaan Laporan Praktik Kerja Lapangan',
                'setting_type' => 'string',
                'setting_group' => 'Umum',
                'description' => 'Deskripsi aplikasi',
                'is_public' => true,
            ],
            [
                'setting_key' => 'max_attachment_size',
                'setting_value' => '10',
                'setting_type' => 'integer',
                'setting_group' => 'Lampiran',
                'description' => 'Batas maksimal ukuran lampiran (MB)',
                'is_public' => false,
            ],
            [
                'setting_key' => 'allowed_attachment_types',
                'setting_value' => 'jpg,jpeg,png,pdf,docx',
                'setting_type' => 'string',
                'setting_group' => 'Lampiran',
                'description' => 'Format file lampiran yang diizinkan',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                [
                    'setting_key' => $setting['setting_key'],
                    'school_id' => null,
                ],
                $setting
            );
        }
    }
}
