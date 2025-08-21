<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Login extends Component
{
    #[Validate('required', message: 'Email address is required.')]
    #[Validate('email', message: 'Pleas enter a valid email address.')]
    public string $email = "";

    #[Validate('required', message: 'Password is required.')]
    #[Validate('min:6', message: 'Password must be at least 6 characters')]
    public string $password = "";

    public bool $remember = false;

    public function login() {
        $this->validate();

        if (!Auth::attempt(["email" => $this->email, "password" => $this->password], $this->remember)) {
            throw ValidationException::withMessages([
                "email" => "These credentials do not match our records",
            ]);
        }

        session()->regenerate();
        $user = Auth::user();
        if ($user->role == 'pasien') {
            // session for patient
            $user = $user->load('patient');
            if ($user->patient) {
                session([
                    'fullname' => $user->patient->nama_lengkap,
                    'mrn' => $user->patient->nomor_rekam_medis,
                    'phonenumber' => $user->patient->nomor_telepon,
                ]);
            }
        } else {
            $user = $user->load('staff');
            if ($user->staff) {
                session([
                    'fullname' => $user->staff->nama_lengkap,
                    'specialist' => $user->staff->spesialis,
                    'position' => $user->staff->jabatan,
                    'phonenumber' => $user->staff->nomor_telepon,
                ]);
            }
        }
        return redirect()->intended('/pages');
    }

    public function render() {
        return view('livewire.auth.login');
    }
}
