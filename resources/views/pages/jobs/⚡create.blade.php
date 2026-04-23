<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use App\Models\Lowongan;

new #[Layout('layouts::dashboard')] class extends Component
{
    #[Validate('required|string|max:255')]
    public $title = '';

    #[Validate('required|string|min:10')]
    public $description = '';

    #[Validate('required|string|min:10')]
    public $requirements = '';

    public function save()
    {
        $this->validate();

        // Menyimpan lowongan ke database
        // company_id otomatis diisi dengan ID user (perusahaan) yang sedang login
        Lowongan::create([
            'company_id' => auth()->id(),
            'title' => $this->title,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'is_active' => true, // Default aktif saat dibuat
        ]);

        // Memberikan flash message dan mengarahkan kembali ke dashboard (atau halaman daftar job milik company)
        session()->flash('message', 'Lowongan kerja berhasil dipublikasikan!');
        return redirect()->route('dashboard'); 
        // Jika Anda sudah memiliki route list job untuk company, ubah 'dashboard' menjadi route tersebut, contoh: 'company.jobs.index'
    }

    public function render()
    {
        return $this->view();
    }
}
?>

<div class="row">
    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Posting Lowongan Kerja Baru</h5>
                <small class="text-muted float-end">Formulir Perekrutan</small>
            </div>
            <div class="card-body">
                <!-- Tampilkan pesan sukses jika ada flash message (meski di class diarahkan ke dashboard, ini opsional untuk jaga-jaga) -->
                @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form wire:submit="save">
                    <!-- Judul Lowongan -->
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul Posisi Pekerjaan</label>
                        <input 
                            type="text" 
                            class="form-control @error('title') is-invalid @enderror" 
                            id="title" 
                            wire:model="title" 
                            placeholder="Contoh: Web Developer, UI/UX Designer" 
                        />
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi Pekerjaan -->
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi Pekerjaan</label>
                        <textarea 
                            id="description" 
                            class="form-control @error('description') is-invalid @enderror" 
                            wire:model="description" 
                            placeholder="Jelaskan secara detail tentang peran, tanggung jawab, dan lingkungan kerja..."
                            rows="5"
                        ></textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Syarat & Kualifikasi -->
                    <div class="mb-3">
                        <label class="form-label" for="requirements">Syarat & Kualifikasi</label>
                        <textarea 
                            id="requirements" 
                            class="form-control @error('requirements') is-invalid @enderror" 
                            wire:model="requirements" 
                            placeholder="Sebutkan pendidikan minimal, keahlian, dan pengalaman yang dibutuhkan (Bisa gunakan list/poin-poin)..."
                            rows="5"
                        ></textarea>
                        @error('requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Publikasikan Lowongan</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary ms-2" wire:loading.attr="disabled">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>