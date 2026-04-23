<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Application;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    public $statusFilter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        // Mengambil lamaran yang terkait dengan lowongan milik perusahaan ini
        $applications = Application::with(['user', 'job'])
            ->whereHas('job', function($query) {
                $query->where('company_id', auth()->id());
            })
            ->when($this->search, function ($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return $this->view([
            'applications' => $applications
        ]);
    }
}
?>

<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kelola /</span> Daftar Pelamar</h4>

    <div class="card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <h5 class="mb-0 mb-2 mb-md-0">Data Pelamar Masuk</h5>
            
            <!-- Filter & Pencarian -->
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm w-auto" wire:model.live="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Diterima</option>
                    <option value="rejected">Ditolak</option>
                </select>
                
                <input 
                    type="text" 
                    class="form-control form-control-sm" 
                    placeholder="Cari nama pelamar..." 
                    wire:model.live.debounce.300ms="search"
                    style="width: 200px;"
                >
            </div>
        </div>
        
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Pelamar</th>
                        <th>Posisi Dilamar</th>
                        <th>Tanggal Apply</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($applications as $application)
                        <tr>
                            <td>
                                <strong>{{ $application->user->name }}</strong><br>
                                <small class="text-muted">{{ $application->user->email }}</small>
                            </td>
                            <td>{{ $application->job->title }}</td>
                            <td>{{ $application->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                @if($application->status === 'pending')
                                    <span class="badge bg-label-warning">Pending</span>
                                @elseif($application->status === 'approved')
                                    <span class="badge bg-label-success">Diterima</span>
                                @else
                                    <span class="badge bg-label-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('applications.review', $application->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bx bx-search-alt me-1"></i> Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <span class="text-muted">Tidak ada pelamar yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer d-flex justify-content-end">
            {{ $applications->links() }}
        </div>
    </div>
</div>
