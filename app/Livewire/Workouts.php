<?php

namespace App\Livewire;

use App\Models\Workout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Workouts extends Component
{
    protected $layout = 'components.layouts.app';
    public $name, $category, $duration, $description;
    public $editingId = null;

    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function openModal($id = null)
    {
        $this->resetForm();
        

        if ($id) {
            $workout = Workout::where('id', $id)->where('user_id', Auth::id())->first();
            if ($workout) {
                $this->editingId = $id;
                $this->name = $workout->name;
                $this->category = $workout->category;
                $this->duration = $workout->duration;
                $this->description = $workout->description;
            }
        }
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->name = '';
        $this->category = '';
        $this->duration = null;
        $this->description = '';
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|max:100',
            'category' => 'required|max:50',
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        if ($this->editingId) {
            Workout::where('id', $this->editingId)
                ->where('user_id', Auth::id())
                ->update([
                    'name' => $this->name,
                    'category' => $this->category,
                    'duration' => $this->duration,
                    'description' => $this->description
                ]);
            $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');
        } else {
            Workout::create([
                'user_id' => Auth::id(),
                'name' => $this->name,
                'category' => $this->category,
                'duration' => $this->duration,
                'description' => $this->description,
            ]);
            $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');
        }

        $this->dispatch('close-modal');
        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->dispatch('confirm-delete', id: $id);
    }

    public function delete($id)
    {
        Workout::where('id', $id)->where('user_id', Auth::id())->delete();
        $this->dispatch('swal:success', title: 'Deleted!', text: 'Data berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.users.workouts', [
            'workouts' => Workout::where('user_id', Auth::id())->latest()->get()
        ]);
    }
}
