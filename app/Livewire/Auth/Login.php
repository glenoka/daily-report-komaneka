<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
        $defaultUser = User::where('email', $defaultEmail)->first();

        if ($defaultUser && Hash::check($this->pin, $defaultUser->password)) {
            Auth::login($defaultUser, $this->remember);
            session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        $matchedUser = User::all()->first(fn (User $user) => Hash::check($this->pin, $user->password));

        if (!$matchedUser) {
            $this->addError('pin', trans('auth.failed'));
            return;
        }

        Auth::login($matchedUser, $this->remember);
        session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
