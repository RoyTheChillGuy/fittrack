<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'user_id' => 1,
                'workout_id' => 1,
                'date' => Carbon::today()->toDateString(),
                'time' => '07:00',
                'status' => 'pending'
            ],
            [
                'user_id' => 1,
                'workout_id' => 2,
                'date' => Carbon::today()->toDateString(),
                'time' => '17:00',
                'status' => 'pending'
            ],
            [
                'user_id' => 2,
                'workout_id' => 3,
                'date' => Carbon::today()->toDateString(),
                'time' => '06:30',
                'status' => 'pending'
            ],
            [
                'user_id' => 2,
                'workout_id' => 4,
                'date' => Carbon::tomorrow()->toDateString(),
                'time' => '08:00',
                'status' => 'pending'
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}
