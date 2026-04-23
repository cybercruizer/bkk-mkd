<?php

use Livewire\Component;
use App\Models\User;

new class extends Component {
    public function render()
    {
        return $this->view([
            'profil' => User::where('role', 'company')->get(),
        ]);
    }
};
?>

<div>
    {{-- When there is no desire, all things are at peace. - Laozi --}}
</div>