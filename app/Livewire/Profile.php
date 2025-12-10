<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Profile extends Component
{
    protected $layout = 'components.layouts.app';
    public $name, $email, $current_password, $password, $password_confirmation;
    public $showPasswordModal = false;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');

    }

    public function openPasswordModal()
    {
        $this->showPasswordModal = true;
        $this->resetPasswordForm();
    }

    public function closePasswordModal()
    {
        $this->showPasswordModal = false;
        $this->resetPasswordForm();
    }

    public function resetPasswordForm()
    {
        $this->current_password = '';
        $this->password = '';
        $this->password_confirmation = '';
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'Current password is incorrect.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->password),
        ]);

        $this->dispatch('swal:success', title: 'Saved!', text: 'Data berhasil disimpan.');

        $this->closePasswordModal();
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
