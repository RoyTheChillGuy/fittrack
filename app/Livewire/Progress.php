<?php

namespace App\Livewire;

use App\Models\Progress as ProgressModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Progress extends Component
{
    protected $layout = 'components.layouts.app';

    public $progresses;

    public $date, $weight, $notes, $calories_burned;
    public $editingId = null;

    public $showModal = false;


    public function mount()
    {
        $this->loadProgresses();
    }

    public function loadProgresses()
    {
        $this->progresses = ProgressModel::where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();
    }

    public function openModal($id = null)
    {
        $this->resetForm();

        if ($id) {
            $progress = ProgressModel::find($id);

            if ($progress && $progress->user_id === Auth::id()) {
                $this->editingId = $id;
                $this->date = $progress->date;
                $this->weight = $progress->weight;
                $this->notes = $progress->note;   // FIX
                $this->calories_burned = $progress->calories_burned;
            }
        }

        $this->dispatch('openModal');
    }

    public function closeModal()
    {
        $this->dispatch('closeModal');
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->date = '';
        $this->weight = '';
        $this->notes = '';
        $this->calories_burned = '';
        $this->editingId = null;
    }

    public function save()
    {
        $this->validate([
            'date' => 'required|date',
            'weight' => 'required|numeric|min:0',
            'calories_burned' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($this->editingId) {
            ProgressModel::where('id', $this->editingId)
                ->where('user_id', Auth::id())
                ->update([
                    'date' => $this->date,
                    'weight' => $this->weight,
                    'note' => $this->notes,            // FIX
                    'calories_burned' => $this->calories_burned,
                ]);

            $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');

        } else {
            ProgressModel::create([
                'user_id' => Auth::id(),
                'date' => $this->date,
                'weight' => $this->weight,
                'note' => $this->notes,              // FIX
                'calories_burned' => $this->calories_burned,
            ]);

            $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');

        }

        $this->loadProgresses();
        $this->closeModal();
    }

    public function delete($id)
    {
        $progress = ProgressModel::find($id);
        

        if ($progress && $progress->user_id === Auth::id()) {
            $progress->delete();
            $this->loadProgresses();

            $this->dispatch('swal:success', title: 'Deleted!', text: 'Data berhasil dihapus.');
        }
    }

   public function confirmDelete($id)
{
    $this->dispatch('swal:confirm', [
        'id' => $id,
        'callback' => 'delete',
        'title' => 'Yakin hapus?',
        'text' => 'Data ini tidak bisa dikembalikan.'
    ]);
}




    public function render()
    {
        return view('livewire.users.progress');
    }
}
