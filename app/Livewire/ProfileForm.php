<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class ProfileForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $confirmPassword = '';

    public function mount(): void
    {
        $this->name  = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function updateProfile(): void
    {
        $this->validate([
            'name'  => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name'  => $this->name,
            'email' => $this->email,
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'mengupdate profil',
            'description' => $this->name,
        ]);

        session()->flash('profileSuccess', 'Profil berhasil diupdate!');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword'     => 'required|min:8',
            'confirmPassword' => 'required|same:newPassword',
        ], [
            'confirmPassword.same' => 'Konfirmasi password tidak cocok.',
        ]);

        if (!Hash::check($this->currentPassword, auth()->user()->password)) {
            $this->addError('currentPassword', 'Password saat ini tidak benar.');
            return;
        }

        auth()->user()->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->currentPassword = '';
        $this->newPassword     = '';
        $this->confirmPassword = '';

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'mengubah password',
            'description' => auth()->user()->name,
        ]);

        session()->flash('passwordSuccess', 'Password berhasil diubah!');
    }

    public function render()
    {
        return view('livewire.profile-form');
    }
}