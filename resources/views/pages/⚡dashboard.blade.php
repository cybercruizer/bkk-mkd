<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Lowongan;
use App\Models\Application;

new #[Layout('layouts::dashboard')]class extends Component
{
    public function render()
    {
        $user = auth()->user();
        $stats = [];

        // Mengambil statistik berdasarkan role
        if ($user->role === 'company') {
            $stats['total_jobs'] = Lowongan::where('company_id', $user->id)->count();
            
            $stats['total_applicants'] = Application::whereHas('job', function($q) use ($user) {
                $q->where('company_id', $user->id);
            })->count();
            
            $stats['pending_applicants'] = Application::whereHas('job', function($q) use ($user) {
                $q->where('company_id', $user->id);
            })->where('status', 'pending')->count();
            
        } elseif ($user->role === 'user') {
            $stats['total_applications'] = Application::where('user_id', $user->id)->count();
            $stats['approved_applications'] = Application::where('user_id', $user->id)->where('status', 'approved')->count();
            $stats['pending_applications'] = Application::where('user_id', $user->id)->where('status', 'pending')->count();
        }

        return $this->view([
            'user' => $user,
            'stats' => $stats
        ]);
    }
}
?>
<div>
    <!-- Kartu Sambutan -->
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat datang kembali, {{ $user->name }}! 🎉</h5>
                            <p class="mb-4">
                                Anda login sebagai <span class="fw-bold">{{ ucfirst($user->role) }}</span>.
                                Berikut adalah ringkasan aktivitas akun Anda hari ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget Statistik -->
    <div class="row">
        @if($user->role === 'company')
            <!-- Statistik untuk Perusahaan -->
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Total Lowongan Dibuat</span>
                        <h3 class="card-title mb-2">{{ $stats['total_jobs'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Total Pelamar Masuk</span>
                        <h3 class="card-title text-success mb-2">{{ $stats['total_applicants'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Pelamar Pending (Belum Direview)</span>
                        <h3 class="card-title text-warning mb-2">{{ $stats['pending_applicants'] }}</h3>
                    </div>
                </div>
            </div>
            
        @elseif($user->role === 'user')
            <!-- Statistik untuk Pencari Kerja -->
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Total Lamaran Dikirim</span>
                        <h3 class="card-title mb-2">{{ $stats['total_applications'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Lamaran Diterima</span>
                        <h3 class="card-title text-success mb-2">{{ $stats['approved_applications'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <span class="fw-semibold d-block mb-1">Menunggu Keputusan</span>
                        <h3 class="card-title text-warning mb-2">{{ $stats['pending_applications'] }}</h3>
                    </div>
                </div>
            </div>
            
        @else
            <!-- Default / Admin -->
            <div class="col-12">
                <div class="alert alert-info">
                    Anda login sebagai Administrator. Gunakan menu sidebar untuk mengelola sistem.
                </div>
            </div>
        @endif
    </div>
</div>