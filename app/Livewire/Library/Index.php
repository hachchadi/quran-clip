<?php

namespace App\Livewire\Library;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function deleteVideo(\App\Models\Video $video)
    {
        if ($video->user_id !== auth()->id()) {
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'غير مصرح لك بحذف هذا الفيديو.']);
            return;
        }

        try {
            if ($video->path && \Illuminate\Support\Facades\Storage::disk('public')->exists($video->path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($video->path);
            }

            $video->delete();
            $this->dispatch('status-update', ['type' => 'success', 'message' => 'تم حذف الفيديو بنجاح.']);
        } catch (\Exception $e) {
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'فشل الحذف: ' . $e->getMessage()]);
        }
    }

    public function render()
    {
        return view('livewire.library.index', [
            'videos' => auth()->user()->videos()->latest()->paginate(12),
        ]);
    }
}
