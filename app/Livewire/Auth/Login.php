<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

#[Layout('layouts.guest')]
class Login extends Component
{
    #[Rule(['required', 'string', 'size:4'])]
    public string $pin = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate();

        $defaultEmail = config('app.default_login_email', 'admin@hotel.com');
        if (!Auth::attempt(['email' => $defaultEmail, 'password' => $this->pin], $this->remember)) {
            $this->addError('pin', trans('auth.failed'));
            return;
        }

        session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
