<?php
// Bootstrap Laravel application for scripting
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Workout;
use App\Models\Schedule;
use App\Models\Progress;

$u = User::first();
if (!$u) {
    echo "no_user\n";
    exit(1);
}

// Workouts
$w = Workout::create([
    'user_id' => $u->id,
    'name' => 'CrafterTest',
    'category' => 'Test',
    'duration' => 12,
    'description' => 'Created by script'
]);
echo "workout_created:" . $w->id . PHP_EOL;

$w->update(['name' => 'CrafterTestUpdated']);
echo "workout_updated:" . $w->name . PHP_EOL;

Workout::destroy($w->id);
echo "workout_deleted:" . $w->id . PHP_EOL;

// Schedules
$wk = Workout::first();
if (!$wk) {
    echo "no_workout_for_schedule\n";
} else {
    $s = Schedule::create([
        'user_id' => $u->id,
        'workout_id' => $wk->id,
        'date' => date('Y-m-d'),
        'time' => '07:00',
        'status' => 'pending'
    ]);
    echo "schedule_created:" . $s->id . PHP_EOL;
    $s->update(['status' => 'completed']);
    echo "schedule_updated:" . $s->status . PHP_EOL;
    Schedule::destroy($s->id);
    echo "schedule_deleted:" . $s->id . PHP_EOL;
}

// Progress
$wk2 = Workout::first();
if (!$wk2) {
    echo "no_workout_for_progress\n";
} else {
    $p = Progress::create([
        'user_id' => $u->id,
        'workout_id' => $wk2->id,
        'date' => date('Y-m-d'),
        'weight' => 80,
        'calories_burned' => 400,
        'note' => 'script progress'
    ]);
    echo "progress_created:" . $p->id . PHP_EOL;
    $p->update(['weight' => 81]);
    echo "progress_updated:" . $p->weight . PHP_EOL;
    Progress::destroy($p->id);
    echo "progress_deleted:" . $p->id . PHP_EOL;
}

// Profile update
$oldName = $u->name;
$u->name = 'ScriptUser';
$u->save();
echo "profile_updated:" . $u->name . PHP_EOL;
$u->name = $oldName;
$u->save();
echo "profile_reverted:" . $u->name . PHP_EOL;

echo "ALL_DONE" . PHP_EOL;
