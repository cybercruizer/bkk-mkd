<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Application;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        // Mengambil riwayat lamaran user yang sedang login
        // Beserta relasi pekerjaan (job) dan perusahaan (company)
        $applications = Application::with(['job', 'job.company'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return $this->view([
            'applications' => $applications
        ]);
    }
}
?>
<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Lowongan /</span> Lamaran Saya</h4>

    <div class="card">
        <h5 class="card-header">Riwayat Lamaran Pekerjaan</h5>
        
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Posisi Pekerjaan</th>
                        <th>Perusahaan</th>
                        <th>Tanggal Melamar</th>
                        <th>Status</th>
                        <th>Pesan Perusahaan</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($applications as $application)
                        <tr>
                            <td>
                                <strong>{{ $application->job->title }}</strong>
                            </td>
                            <td>
                                {{ $application->job->company->name ?? 'Perusahaan Tidak Diketahui' }}
                            </td>
                            <td>
                                {{ $application->created_at->format('d M Y') }}
                            </td>
                            <td>
                                @if($application->status === 'pending')
                                    <span class="badge bg-label-warning">Sedang Direview</span>
                                @elseif($application->status === 'approved')
                                    <span class="badge bg-label-success">Diterima / Lanjut</span>
                                @else
                                    <span class="badge bg-label-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($application->company_message)
                                    <!-- Menampilkan pesan jika diisi oleh perusahaan -->
                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#msg-{{ $application->id }}" aria-expanded="false" aria-controls="msg-{{ $application->id }}">
                                        Lihat Pesan
                                    </button>
                                @else
                                    <span class="text-muted small">Tidak ada pesan</span>
                                @endif
                            </td>
                        </tr>
                        <!-- Baris Tambahan untuk Pesan Collapse (Sneat / Bootstrap 5) -->
                        @if($application->company_message)
                        <tr class="collapse" id="msg-{{ $application->id }}">
                            <td colspan="5" class="bg-light text-wrap">
                                <div class="p-3 border-start border-info border-3">
                                    <strong class="d-block mb-1 text-info">Pesan dari {{ $application->job->company->name }}:</strong>
                                    {{ $application->company_message }}
                                </div>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="mb-3">
                                    <i class="bx bx-briefcase text-muted" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="text-muted">Anda belum melamar pekerjaan apa pun.</h6>
                                <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-2">Cari Lowongan Sekarang</a>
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