<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;


new #[Layout('layouts::auth')]class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function login()
    {
        $this->validate();

        // Mencoba melakukan otentikasi dengan email dan password
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            // Mencegah session fixation attack
            session()->regenerate();
            
            // Redirect ke dashboard atau halaman yang dituju sebelumnya
            return redirect()->intended(route('dashboard'));
        }

        // Jika gagal, kembalikan pesan error pada field email
        $this->addError('email', 'Kredensial yang diberikan tidak cocok dengan data kami.');
    }

    public function render()
    {
        return $this->view();
    }
}
?>
<div class="card">
    <div class="card-body">
        <!-- Logo bisa ditaruh di sini jika ada -->
        <h4 class="mb-2">Selamat Datang di Job Board! 👋</h4>
        <p class="mb-4">Silakan masuk menggunakan akun Anda</p>

        <form wire:submit="login">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    wire:model="email" 
                    placeholder="Masukkan email Anda" 
                    autofocus 
                />
                @error('email') 
                    <div class="invalid-feedback">{{ $message }}</div> 
                @enderror
            </div>
            
            <div class="mb-3 form-password-toggle">
                <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                    <!-- <a href="#">Lupa Password?</a> -->
                </div>
                <div class="input-group input-group-merge">
                    <input 
                        type="password" 
                        id="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        wire:model="password" 
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" 
                        aria-describedby="password" 
                    />
                </div>
                @error('password') 
                    <div class="text-danger small mt-1">{{ $message }}</div> 
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" wire:model="remember" />
                    <label class="form-check-label" for="remember-me"> Ingat Saya </label>
                </div>
            </div>
            
            <div class="mb-3">
                <button class="btn btn-primary d-grid w-100" type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove>Masuk</span>
                    <span wire:loading>Memproses...</span>
                </button>
            </div>
        </form>

        <p class="text-center">
            <span>Baru di platform kami?</span>
            <a href="{{ route('register') }}">
                <span>Buat akun baru</span>
            </a>
        </p>
    </div>
</div>