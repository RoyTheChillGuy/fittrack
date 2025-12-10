<?php

namespace App\Livewire\Trainer;

use App\Models\User;
use Livewire\Component;

class Monitoring extends Component
{
    public $selectedUser = null;
    public $keyword = '';

    public function openUser($id)
    {
        $this->selectedUser = User::with(['assignedTasks.workout', 'progresses'])->find($id);
    }

    public function closeModal()
    {
        $this->selectedUser = null;
    }

    // --- FILTERED USERS ---
    public function getFilteredUsersProperty()
    {
        $query = User::where('role', 'user')
            ->with(['assignedTasks.workout', 'progresses']);

        if ($this->keyword) {
            $query->where('name', 'like', "%{$this->keyword}%");
        }

        return $query->get();
    }



    public function render()
    {
        return view('livewire.trainer.monitoring', [
            'users' => $this->filteredUsers
        ]);
    }
}
