<?php

use Livewire\Attributes\{Layout, Validate, Title};
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts::auth',['title'=>'Daftar Akun'])] class extends Component
{
    #[Validate('required|min:2')]
    public string $name = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|min:6')]
    public string $password = '';

    #[Validate('required|in:user,company')]
    public string $role = 'user';

    public function register(): void
    {
        $this->validate();

        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
            'role'     => $this->role,
        ]);

        Auth::login($user);

        $this->redirect(route('login'), navigate: true);
    }

    public function render(): \Illuminate\View\View
    {
        return $this->view();
    }
}
?>

<div class="card">
    <div class="card-body">
        <h4 class="mb-2">Daftar Akun Baru 🚀</h4>
        <form wire:submit="register">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" wire:model="name" class="form-control" />
                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" wire:model="email" class="form-control" />
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" wire:model="password" class="form-control" />
                @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Mendaftar Sebagai</label>
                <select wire:model="role" class="form-select">
                    <option value="user">Pencari Kerja</option>
                    <option value="company">Perusahaan</option>
                </select>
                @error('role') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-primary d-grid w-100">
                Daftar
            </button>
        </form>
        <p class="text-center mt-3 mb-0">
            Sudah punya akun? <a href="{{ route('login') }}" wire:navigate>Masuk</a>
        </p>
    </div>
</div>