<?php

namespace App\Livewire\Company;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Lowongan;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Fungsi untuk mengubah status Aktif / Tidak Aktif (Toggle)
    public function toggleStatus($jobId)
    {
        $job = Lowongan::where('company_id', auth()->id())->findOrFail($jobId);
        $job->update([
            'is_active' => !$job->is_active
        ]);

        session()->flash('message', 'Status lowongan "' . $job->title . '" berhasil diubah.');
    }

    // Fungsi untuk menghapus lowongan
    public function deleteJob($jobId)
    {
        $job = Lowongan::where('company_id', auth()->id())->findOrFail($jobId);
        $job->delete();

        session()->flash('message', 'Lowongan berhasil dihapus.');
    }

    public function render()
    {
        $jobs = Lowongan::where('company_id', auth()->id())
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return $this->view([
            'jobs' => $jobs
        ]);
    }
}
?>

<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold py-1 mb-0">Kelola Lowongan Saya</h4>
        <a href="{{ route('jobs.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Buat Lowongan Baru
        </a>
    </div>

    <!-- Notifikasi -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Lowongan</h5>
            <div style="width: 250px;">
                <input type="text" class="form-control form-control-sm" placeholder="Cari judul lowongan..." wire:model.live.debounce.300ms="search">
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul Posisi</th>
                        <th>Tanggal Dibuat</th>
                        <th>Total Pelamar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($jobs as $job)
                        <tr>
                            <td><strong>{{ $job->title }}</strong></td>
                            <td>{{ $job->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $job->applications()->count() }} Pelamar</span>
                            </td>
                            <td>
                                @if($job->is_active)
                                    <span class="badge bg-label-success">Aktif</span>
                                @else
                                    <span class="badge bg-label-secondary">Tutup</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('jobs.edit', $job->id) }}">
                                            <i class="bx bx-edit-alt me-1"></i> Edit
                                        </a>
                                        <button class="dropdown-item text-warning" wire:click="toggleStatus({{ $job->id }})">
                                            <i class="bx bx-power-off me-1"></i> {{ $job->is_active ? 'Tutup Lowongan' : 'Aktifkan Kembali' }}
                                        </button>
                                        <button class="dropdown-item text-danger" wire:click="deleteJob({{ $job->id }})" wire:confirm="Apakah Anda yakin ingin menghapus lowongan ini beserta semua data pelamarnya?">
                                            <i class="bx bx-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <span class="text-muted">Anda belum membuat lowongan pekerjaan apapun.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer d-flex justify-content-end">
            {{ $jobs->links() }}
        </div>
    </div>
</div>