<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $schoolCode = 'SMKN1-SUNGAI-PINANG';

        $schoolExists = DB::table('schools')
            ->where('school_code', $schoolCode)
            ->exists();

        if (!$schoolExists) {
            DB::table('schools')->insert([
                'school_code' => $schoolCode,
                'school_name' => 'SMK NEGERI 1 SUNGAI PINANG',
                'school_level' => 'SMK',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
