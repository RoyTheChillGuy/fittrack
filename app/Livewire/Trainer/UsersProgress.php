<?php

namespace App\Livewire\Trainer;

use Livewire\Component;
use App\Models\Progress;
use App\Models\User;

class UsersProgress extends Component
{
    public function render()
    {
        // Load users who have progress records within the last 7 days
        $sevenDaysAgo = now()->subDays(7)->toDateString();

        $users = User::with([
            'progresses' => function ($q) use ($sevenDaysAgo) {
                $q->where('date', '>=', $sevenDaysAgo)
                    ->orderBy('date', 'asc');
            }
        ])->whereHas('progresses', function ($q) use ($sevenDaysAgo) {
            $q->where('date', '>=', $sevenDaysAgo);
        })->orderBy('name')
            ->get();

        return view('livewire.trainer.users-progress', [
            'users' => $users
        ]);
    }
}
