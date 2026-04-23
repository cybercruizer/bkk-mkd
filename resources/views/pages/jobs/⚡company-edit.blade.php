<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use App\Models\Lowongan;


new #[Layout('layouts::dashboard')] class extends Component
{
    public Lowongan $job;

    #[Validate('required|string|max:255')]
    public $title;

    #[Validate('required|string|min:10')]
    public $description;

    #[Validate('required|string|min:10')]
    public $requirements;

    public function mount(Lowongan $lowongan)
    {
        // Pastikan hanya pemilik yang bisa mengedit
        //dd($job->company_id, auth()->id());
        if ($lowongan->company_id !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan mengedit lowongan ini.');
        }

        $this->job = $lowongan;
        $this->title = $lowongan->title;
        $this->description = $lowongan->description;
        $this->requirements = $lowongan->requirements;
    }

    public function update()
    {
        $this->validate();

        $this->job->update([
            'title' => $this->title,
            'description' => $this->description,
            'requirements' => $this->requirements,
        ]);

        session()->flash('message', 'Lowongan berhasil diperbarui!');
        return redirect()->route('company.jobs.index');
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
                <h5 class="mb-0">Edit Lowongan Pekerjaan</h5>
                <small class="text-muted float-end">Formulir Perekrutan</small>
            </div>
            <div class="card-body">
                <form wire:submit="update">
                    <!-- Judul Lowongan -->
                    <div class="mb-3">
                        <label class="form-label" for="title">Judul Posisi Pekerjaan</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" wire:model="title" />
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Deskripsi Pekerjaan -->
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi Pekerjaan</label>
                        <textarea id="description" class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="5"></textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Syarat & Kualifikasi -->
                    <div class="mb-3">
                        <label class="form-label" for="requirements">Syarat & Kualifikasi</label>
                        <textarea id="requirements" class="form-control @error('requirements') is-invalid @enderror" wire:model="requirements" rows="5"></textarea>
                        @error('requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove>Simpan Perubahan</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                    <a href="{{ route('company.jobs.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>