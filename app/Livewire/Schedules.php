<?php

namespace App\Livewire;

use App\Models\Schedule;
use App\Models\Workout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Schedules extends Component
{
    protected $layout = 'components.layouts.app';

    public $schedules;
    public $workouts;

    public $workout_id;
    public $date;
    public $time;
    public $status = 'pending';

    public $editingId = null;
    public $showModal = false;

    public function mount()
    {
        $this->loadSchedules();
        $this->workouts = Workout::where('user_id', Auth::id())->get();
    }

    public function loadSchedules()
    {
        $this->schedules = Schedule::with('workout')
            ->where('user_id', Auth::id())
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }

    public function openModal($id = null)
    {
        $this->resetErrorBag();
        $this->resetValidation();

        if ($id) {
            // EDIT MODE
            $schedule = Schedule::findOrFail($id);

            $this->editingId = $schedule->id;
            $this->workout_id = $schedule->workout_id;
            $this->date = $schedule->date;
            $this->time = $schedule->time;
            $this->status = $schedule->status;

        } else {
            // ADD MODE
            $this->editingId = null;
            $this->workout_id = '';
            $this->date = '';
            $this->time = '';
            $this->status = 'pending';
        }

        // Munculkan modal
        $this->dispatch('showModal');
    }


    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->workout_id = '';
        $this->date = '';
        $this->time = '';
        $this->status = 'pending';
        $this->editingId = null;
    }

    public function save()
    {
        $this->validate([
            'workout_id' => 'required|exists:workouts,id',
            'date' => 'required|date',
            'time' => 'required',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        if ($this->editingId) {
            Schedule::where('user_id', Auth::id())
                ->where('id', $this->editingId)
                ->update([
                    'workout_id' => $this->workout_id,
                    'date' => $this->date,
                    'time' => $this->time,
                    'status' => $this->status,
                ]);
        } else {
            Schedule::create([
                'user_id' => Auth::id(),
                'workout_id' => $this->workout_id,
                'date' => $this->date,
                'time' => $this->time,
                'status' => $this->status,
            ]);
        }

        // 👉 FIX PENTING
        $this->loadSchedules();

        $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');
        $this->dispatch('close-modal');
        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->dispatch('confirm-delete', id: $id);
    }

    public function delete($id)
    {
        $schedule = Schedule::where('user_id', Auth::id())->find($id);

        if ($schedule) {
            $schedule->delete();

            // 👉 FIX
            $this->loadSchedules();

            $this->dispatch('swal:success', title: 'Deleted!', text: 'Data berhasil dihapus.');
        }
    }


    public function render()
    {
        return view('livewire.users.schedules');
    }
}
