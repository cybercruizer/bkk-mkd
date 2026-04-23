<?php
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Lowongan;

// Menggunakan layout dasar (app.blade.php) yang tidak memiliki sidebar

new #[Layout('layouts::app')] class extends Component
{
    public function render()
    {
        // Mengambil 6 lowongan kerja terbaru yang sedang aktif
        $latestJobs = Lowongan::with('company')
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return $this->view( [
            'latestJobs' => $latestJobs
        ]);
    }
}
?>

<div class="d-flex flex-column min-vh-100">
    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container-xxl">
            <a class="navbar-brand fw-bold text-primary fs-4" href="/">
                💼 JobBoard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('dashboard') }}">Masuk Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="nav-link text-dark fw-medium" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('register') }}">Daftar Sekarang</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-label-primary py-5 text-center flex-grow-0">
        <div class="container-xxl py-5">
            <h1 class="display-5 fw-extrabold text-primary mb-3">Temukan Karir Impianmu Hari Ini</h1>
            <p class="lead text-muted mb-4 mx-auto" style="max-width: 600px;">
                Platform portal lowongan kerja terpercaya. Temukan ribuan lowongan dari perusahaan terkemuka dan mulai langkah baru dalam perjalanan karirmu.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Mulai Sekarang</a>
                <a href="#latest-jobs" class="btn btn-outline-primary btn-lg px-4">Lihat Lowongan</a>
            </div>
        </div>
    </div>

    <!-- Section Lowongan Terbaru -->
    <div id="latest-jobs" class="container-xxl flex-grow-1 py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Lowongan Terbaru</h2>
            <p class="text-muted">Pekerjaan menarik yang baru saja ditambahkan</p>
        </div>

        <div class="row g-4">
            @forelse ($latestJobs as $job)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold mb-0">{{ $job->title }}</h5>
                                <span class="badge bg-label-success">Baru</span>
                            </div>
                            <h6 class="text-primary mb-3">
                                <i class="bx bx-buildings me-1"></i> {{ $job->company->name ?? 'Perusahaan' }}
                            </h6>
                            <p class="card-text text-muted" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $job->description }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0">
                            @auth
                                <a href="{{ route('jobs.apply', $job->id) }}" class="btn btn-outline-primary w-100">Lamar Sekarang</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Masuk untuk Melamar</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="badge bg-label-secondary p-4 rounded-circle mb-3">
                        <i class="bx bx-search fs-1"></i>
                    </div>
                    <h5>Belum Ada Lowongan</h5>
                    <p class="text-muted">Saat ini belum ada lowongan pekerjaan yang tersedia.</p>
                </div>
            @endforelse
        </div>
        
        @if($latestJobs->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('login') }}" class="btn btn-secondary">Eksplorasi Lebih Banyak Pekerjaan</a>
            </div>
        @endif
    </div>

    <!-- Footer Section -->
    <footer class="footer bg-white shadow-sm mt-auto border-top py-4">
        <div class="container-xxl text-center">
            <div class="mb-3">
                <a href="#" class="text-primary mx-2 fs-4"><i class="bx bxl-facebook-circle"></i></a>
                <a href="#" class="text-primary mx-2 fs-4"><i class="bx bxl-twitter"></i></a>
                <a href="#" class="text-primary mx-2 fs-4"><i class="bx bxl-instagram"></i></a>
                <a href="#" class="text-primary mx-2 fs-4"><i class="bx bxl-linkedin-square"></i></a>
            </div>
            <p class="mb-0 text-muted">
                &copy; {{ date('Y') }} <strong>JobBoard</strong>. Semua Hak Cipta Dilindungi. 
                <br class="d-md-none"> Dibuat menggunakan Laravel & Sneat Template.
            </p>
        </div>
    </footer>
</div>