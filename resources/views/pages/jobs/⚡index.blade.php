<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Lowongan;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    // Properti untuk fitur pencarian
    public $search = '';

    // Menggunakan pagination theme bootstrap
    protected $paginationTheme = 'bootstrap';

    // Reset halaman ke 1 setiap kali user mengetik di kotak pencarian
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $jobs = Lowongan::with('company')
            ->where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhereHas('company', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->latest()
            ->paginate(6); // Menampilkan 6 lowongan per halaman

        return $this->view([
            'jobs' => $jobs
        ]);
    }
}
?>
<div>
    <div class="row mb-4">
        <div class="col-md-6 col-12">
            <h4 class="fw-bold py-1 mb-0"><span class="text-muted fw-light">Lowongan /</span> Temukan Karir Impianmu</h4>
        </div>
        <!-- Kotak Pencarian -->
        <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
            <div class="input-group input-group-merge">
                <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="Cari posisi atau nama perusahaan..." 
                    aria-label="Cari posisi" 
                    aria-describedby="basic-addon-search31"
                    wire:model.live.debounce.300ms="search"
                />
            </div>
        </div>
    </div>

    <!-- Tampilkan indikator loading saat mencari -->
    <div wire:loading wire:target="search" class="w-100 text-center mb-4">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="row">
        @forelse ($jobs as $job)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1 text-truncate" title="{{ $job->title }}">{{ $job->title }}</h5>
                                <h6 class="card-subtitle text-muted">{{ $job->company->name ?? 'Perusahaan Rahasia' }}</h6>
                            </div>
                            <span class="badge bg-label-success">Aktif</span>
                        </div>
                        <p class="card-text text-truncate" style="max-height: 3rem; overflow: hidden;" title="{{ $job->description }}">
                            {{ Str::limit($job->description, 100) }}
                        </p>
                        
                        <div class="d-flex mt-auto align-items-center text-muted text-sm">
                            <small>🕒 Diposting {{ $job->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="{{ route('jobs.apply', $job->id) }}" class="btn btn-primary w-100">Lamar Sekarang</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center" role="alert">
                    <h6 class="alert-heading fw-bold mb-1">Lowongan tidak ditemukan!</h6>
                    <span>Maaf, belum ada lowongan pekerjaan yang cocok dengan pencarian Anda saat ini.</span>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Paginasi -->
    <div class="d-flex justify-content-center mt-4">
        {{ $jobs->links() }}
    </div>
</div>