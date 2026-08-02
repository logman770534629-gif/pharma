<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ViolationType;

class ViolationTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'أدوية منتهية أو تالفة',
            'مخالفة تسعيرة الدواء',
            'غياب الصيدلي المسؤول',
            'سوء تخزين/تهوية',
            'أدوية مهربة/غير مسجلة',
            'عمالة بدون ترخيص',
            'مخالفة أخرى',
        ];

        foreach ($types as $type) {
            ViolationType::firstOrCreate(['name' => $type]);
        }
    }
}