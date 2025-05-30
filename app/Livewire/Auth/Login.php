<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

#[Layout('components.layouts.guest')]
class Login extends Component
{

    public $email, $password;

    use Toast;

    public function render()
    {
        return view('livewire.auth.login');
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $user = Auth::user();
            if ($user->hasRole('admin')) {
                session()->flash('message', 'Login successful.');
                $this->redirectRoute('dashboard');
            } else {
                Auth::logout();
                $this->error("Invalid credentials.");
            }
        } else {
            $this->error("Invalid credentials.");
        }
    }
}
