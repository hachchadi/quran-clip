<?php

namespace App\Livewire\Library;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.library.index', [
            'videos' => auth()->user()->videos()->latest()->paginate(12),
        ]);
    }
}
