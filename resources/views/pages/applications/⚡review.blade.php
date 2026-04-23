<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Application;

new #[Layout('layouts::dashboard')] class extends Component
{
    public Application $application;
    public $status;
    public $company_message;

    public function mount(Application $application)
    {
        // Proteksi: Pastikan yang mengakses adalah company pemilik lowongan
        if ($application->job->company_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mereview lamaran ini.');
        }
        
        $this->application = $application;
        $this->status = $application->status;
        $this->company_message = $application->company_message;
    }

    public function saveReview()
    {
        $this->application->update([
            'status' => $this->status,
            'company_message' => $this->company_message
        ]);
        
        session()->flash('message', 'Keputusan review berhasil disimpan!');
        return redirect()->route('applications.index');
    }

    public function render()
    {
        return $this->view();
    }
}
?>
<div class="card">
    <div class="card-header">Review Pelamar: {{ $application->user->name }}</div>
    <div class="card-body">
        <p><strong>Lowongan:</strong> {{ $application->job->title }}</p>
        <p><strong>Dokumen CV:</strong> 
            @if($application->getFirstMediaUrl('documents'))
                <a href="{{ $application->getFirstMediaUrl('documents') }}" target="_blank">Download CV</a>
            @else
                Tidak ada dokumen.
            @endif
        </p>

        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <form wire:submit="saveReview">
            <div class="mb-3">
                <label class="form-label">Status Penerimaan</label>
                <select wire:model="status" class="form-select">
                    <option value="pending">Pending</option>
                    <option value="approved">Diterima (Approve)</option>
                    <option value="rejected">Ditolak (Reject)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Pesan Kustom (misal: jadwal interview)</label>
                <textarea wire:model="company_message" class="form-control" rows="4"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Simpan Keputusan</button>
        </form>
    </div>
</div>