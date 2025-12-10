<?php

namespace App\Livewire\Trainer;

use App\Models\User;
use App\Models\Workout;
use Livewire\Component;
use App\Models\WorkoutTask;

class AssignTask extends Component
{
    public $selectedUser;
    public $selectedWorkout;
    public $deadline;
    public $notes;

    public $users;
    public $workouts;

    public function mount()
    {
        // ❗ Ambil hanya user biasa, bukan trainer
        $this->users = User::where('role', 'user')->get();

        $this->workouts = Workout::all();
    }

    public function assign()
    {
        $this->validate([
            'selectedUser' => 'required|exists:users,id',
            'selectedWorkout' => 'required|exists:workouts,id',
        ]);

        // ❗ Keamanan tambahan: pastikan yang dipilih bukan trainer
        $target = User::find($this->selectedUser);

        if ($target->role !== 'user') {
            $this->dispatch('swal:error', title: 'Error!', text: 'Tidak boleh memberi tugas ke trainer.');
            return;
        }

        WorkoutTask::create([
            'trainer_id' => auth()->id(),
            'user_id' => $this->selectedUser,
            'workout_id' => $this->selectedWorkout,
            'deadline' => $this->deadline,
            'notes' => $this->notes,
        ]);

        $this->dispatch('swal:success', title: 'Saved!', text: 'Tugas telah diberikan.');

        $this->reset(['selectedUser', 'selectedWorkout', 'deadline', 'notes']);
    }

    public function render()
    {
        return view('livewire.trainer.assign-task');
    }
}
