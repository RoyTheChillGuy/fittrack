<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.guest')]
#[Title('Login')]
class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    protected $messages = [
        'email.required' => 'Email harus diisi',
        'email.email' => 'Format email tidak valid',
        'password.required' => 'Password harus diisi',
        'password.min' => 'Password minimal 6 karakter',
    ];

    public function login()
{
    $this->validate();

    if (Auth::attempt([
        'email' => $this->email, 
        'password' => $this->password
    ], $this->remember)) {

        session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'trainer') {
            return redirect()->route('trainer.progress');
        }

        return redirect()->intended(route('dashboard'));
    }

    $this->addError('email', 'Email atau password salah.');

    $this->password = '';
}


    public function render()
    {
        return view('livewire.auth.login');
    }
}