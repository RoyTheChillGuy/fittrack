<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Progress;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        $progresses = [
            [
                'user_id' => 1,
                'date' => '2025-10-28',
                'weight' => 70,
                'calories_burned' => 300,
                'note' => 'Jogging 30 menit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'date' => '2025-10-29',
                'weight' => 69.5,
                'calories_burned' => 250,
                'note' => 'Push-up dan plank',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($progresses as $progress) {
            Progress::create($progress);
        }
    }
}
