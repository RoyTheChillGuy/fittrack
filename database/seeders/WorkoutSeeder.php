<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Workout;

class WorkoutSeeder extends Seeder
{
    public function run()
{
    $list = [
        'Push-Up', 'Pull-Up', 'Sit-Up', 'Plank', 'Jogging',
        'Running', 'Squat', 'Lunges', 'Burpees', 'Jumping Jacks'
    ];

    foreach ($list as $name) {
        Workout::create([
            'name' => $name,
            'user_id' => auth()->id() ?? 1
        ]);
    }
}

}
