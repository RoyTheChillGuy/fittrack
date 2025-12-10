<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class SearchUser extends Component
{
    public $keyword = '';
    public $selectedUser = null;
    public $showModal = false;

    public function getFilteredUsersProperty()
    {
        if (!$this->keyword) {
            return collect();
        }

        return User::where('name', 'like', "%{$this->keyword}%")->get();
    }

    public function openUser($id)
    {
        $this->selectedUser = User::with([
            'assignedTasks.workout',
            'progresses'
        ])->find($id);
        $this->showModal = true;
    }


    public function back()
    {
        $this->selectedUser = null;
        $this->showModal = false;
    }


    public function render()
    {
        return view('livewire.trainer.search-user', [
            'users' => $this->filteredUsers
        ]);
    }
}
