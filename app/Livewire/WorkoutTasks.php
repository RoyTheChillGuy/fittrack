<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\WorkoutTask;

class WorkoutTasks extends Component
{
    public function markDone($id)
    {
        $task = WorkoutTask::where('user_id', auth()->id())->findOrFail($id);
        $task->status = 'done';
        $task->save();
    }

public function render()
{
    return view('livewire.users.workout-tasks', [
        'tasks' => WorkoutTask::with('workout')
            ->where('user_id', auth()->id())
            ->where('created_at', '>=', now()->subDays(7)) // ⬅️ TAMBAHKAN INI
            ->latest()
            ->get()
    ]);
}
 
}
