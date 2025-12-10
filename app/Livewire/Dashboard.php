<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Progress;
use Livewire\Component;
use App\Models\Schedule;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public $totalUsers;
    public $recentData;
    public $todayWorkouts = [];
    public $weeklyProgress = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->totalUsers = User::count();

        $this->recentData = User::latest()->take(5)->get();

        $this->todayWorkouts = Schedule::with('workout')
            ->where('user_id', auth()->id())
            ->whereDate('date', now()->toDateString())
            ->orderBy('time')
            ->get();

        // progress mingguan
        $this->weeklyProgress = Progress::where('user_id', auth()->id())
            ->where('date', '>=', now()->subDays(6))
            ->orderBy('date', 'asc')
            ->get()
            ->groupBy(fn($item) => \Carbon\Carbon::parse($item->date)->format('d M'))
            ->map(fn($day) => $day->sum('calories_burned'))
            ->all();
    }

    public function refresh()
    {
        $this->loadData();
        $this->dispatch('data-updated');
    }

    public function render()
    {
        return view('livewire.users.dashboard', [
            'chartData' => $this->weeklyProgress,
        ]);
    }
}
