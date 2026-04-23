<?php
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use App\Models\Lowongan;
use App\Models\Application;


new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    public Lowongan $lowongan;

    #[Validate('required|file|mimes:pdf,doc,docx|max:2048')]
    public $cv;

    #[Validate('nullable|string')]
    public $cover_letter;

    public function mount(Lowongan $lowongan)
    {
        $this->lowongan = $lowongan;
    }

    public function apply()
    {
        $this->validate();

        $application = Application::create([
            'job_id' => $this->lowongan->id,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        // Upload dokumen persyaratan via Spatie MediaLibrary
        if ($this->cv) {
            $application->addMedia($this->cv->getRealPath())
                        ->usingName($this->cv->getClientOriginalName())
                        ->toMediaCollection('documents');
        }

        session()->flash('message', 'Lamaran berhasil dikirim!');
        return redirect()->route('my-applications');
    }

    public function render()
    {
        return $this->view();
    }
}
?>
<div class="card">
    <div class="card-header">Lamar Lowongan: {{ $lowongan->title }}</div>
    <div class="card-body">
        <form wire:submit="apply">
            <div class="mb-3">
                <label class="form-label">Upload CV (PDF/Word)</label>
                <input type="file" wire:model="cv" class="form-control">
                @error('cv') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Cover Letter (Opsional)</label>
                <textarea wire:model="cover_letter" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">Kirim Lamaran</button>
        </form>
    </div>
</div>
