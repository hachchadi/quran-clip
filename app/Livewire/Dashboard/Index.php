<?php

namespace App\Livewire\Dashboard;

use App\Models\Background;
use App\Models\Surah;
use App\Models\Video;
use Livewire\Component;
use App\Models\Reciter;
use Livewire\WithPagination;

use Livewire\WithFileUploads;

class Index extends Component
{
    use WithPagination, WithFileUploads;

    public $surah_id;
    public $background_id;
    public $reciter_id;
    public $start_ayah = 1;
    public $end_ayah = 1;
    public $search = '';
    public $aspect_ratio = '16:9'; // Default ratio
    public $font_id;
    public $ambient_id;
    public $show_translation = false;
    public $videoFile; // For final upload

    public function updatingSearch()
    {
        $this->resetPage('backgroundsPage');
    }

    public function mount()
    {
        $this->surah_id = Surah::first()->id ?? null;
        $this->background_id = Background::first()->id ?? null;
        $this->reciter_id = Reciter::where('is_active', true)->first()->id ?? null;
        $this->font_id = \App\Models\Font::where('is_active', true)->first()->id ?? null;
        $this->ambient_id = \App\Models\AmbientSound::where('url', 'none')->first()->id ?? null;
        
        if ($this->surah_id) {
            $this->updatedSurahId($this->surah_id);
        }
    }


    public function updatedSurahId($value)
    {
        $surah = Surah::find($value);
        if ($surah) {
            $this->start_ayah = 1;
            $this->end_ayah = min(7, $surah->verses_count); // Default to first 7 ayahs or total
        }
    }

    public function updatedStartAyah($value)
    {
        if ($this->end_ayah < $value) {
            $this->end_ayah = $value;
        }
    }

    
    public function generateVideo()
    {
        $surah = Surah::findOrFail($this->surah_id);
        $reciter = Reciter::findOrFail($this->reciter_id);
        $background = Background::findOrFail($this->background_id);
        $font = \App\Models\Font::findOrFail($this->font_id);
        $ambient = \App\Models\AmbientSound::findOrFail($this->ambient_id);

        $this->validate([
            'surah_id' => 'required|exists:surahs,id',
            'background_id' => 'required|exists:backgrounds,id',
            'reciter_id' => 'required|integer|exists:reciters,id',
            'font_id' => 'required|exists:fonts,id',
            'ambient_id' => 'required|exists:ambient_sounds,id',
            'start_ayah' => 'required|integer|min:1|max:' . $surah->verses_count,
            'end_ayah' => 'required|integer|min:' . $this->start_ayah . '|max:' . $surah->verses_count,
        ]);

        // Estimation: approx 15s per verse (average for safety)
        $verseCount = ($this->end_ayah - $this->start_ayah + 1);
        $estimatedSeconds = $verseCount * 18; // Slightly higher buffer

        if ($estimatedSeconds > 90) { // Safety margin: allowing up to 90s est. but user warned at 60s
            $this->addError('end_ayah', 'عدد الآيات كبير جداً. يرجى اختيار مدى أقل (أقل من دقيقة واحدة).');
            return;
        }

        $video = Video::create([
            'user_id' => auth()->id(),
            'surah_id' => $this->surah_id,
            'background_id' => $this->background_id,
            'reciter_id' => $this->reciter_id,
            'start_ayah' => $this->start_ayah,
            'end_ayah' => $this->end_ayah,
            'status' => \App\Enums\VideoStatus::PROCESSING,
        ]);

        // Fetch Verses with text for overlay
        $versesQuery = \App\Models\Verse::where('surah_id', $this->surah_id)
            ->whereBetween('verse_number', [$this->start_ayah, $this->end_ayah])
            ->orderBy('verse_number')
            ->get()
            ->keyBy('verse_number');

        $audioSegments = [];
        for ($i = $this->start_ayah; $i <= $this->end_ayah; $i++) {
            $s = str_pad($this->surah_id, 3, '0', STR_PAD_LEFT);
            $a = str_pad($i, 3, '0', STR_PAD_LEFT);
            $reciterSlug = $reciter->identifier ?? $reciter->slug; 
            
            $url = "https://everyayah.com/data/{$reciter->identifier}/{$s}{$a}.mp3";
            $v = $versesQuery[$i] ?? null;
            $text = $v ? $v->text_uthmani : '';
            
            if ($this->show_translation && $v && $v->translation_en) {
                $text .= "\n(" . $v->translation_en . ")";
            }

            $audioSegments[] = [
                'url' => $url,
                'text' => $text,
                'number' => $i
            ];
        }

        // Dispatch event for front-end to start encoding
        $this->dispatch('start-encoding', [
            'videoId' => $video->id,
            'componentId' => $this->getId(),
            'audioSegments' => $audioSegments,
            'aspectRatio' => $this->aspect_ratio,
            'fontName' => $font->font_handle,
            'fontUrl' => url($font->url),
            'ambientUrl' => $ambient->url !== 'none' ? url($ambient->url) : null,
            'ambientVolume' => $ambient->default_volume,
            'backgroundUrl' => str_starts_with($background->video_path, 'http') 
                ? $background->video_path 
                : url($background->video_path),
        ]);

        session()->flash('status', 'بدأ العمل على فيديو القرآن الكريم في متصفحك!');
    }

    public function saveVideo($videoId)
    {
        \Illuminate\Support\Facades\Log::info("SaveVideo: STANDARD FLOW. processing videoId: $videoId");

        if (!$this->videoFile) {
            \Illuminate\Support\Facades\Log::error("SaveVideo: No file uploaded.");
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'لم يتم استلام ملف الفيديو.']);
            return;
        }


        $video = Video::findOrFail($videoId);
        $targetFileName = 'generated_' . $videoId . '_' . time() . '.mp4';

        try {
            // Standard Livewire/Laravel Storage Method
            // This handles moving from temp to public and setting visibility
            $finalPath = $this->videoFile->storePubliclyAs('videos', $targetFileName, 'public');
            
            \Illuminate\Support\Facades\Log::info("SaveVideo: Saved to $finalPath");

            $video->update([
                'status' => \App\Enums\VideoStatus::COMPLETED,
                'path' => $finalPath
            ]);

            $this->dispatch('encoding-finished');
            $this->dispatch('status-update', ['type' => 'success', 'message' => 'تم حفظ الفيديو بنجاح']);
            
            // Reset the property to clean up
            $this->reset('videoFile');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("SaveVideo: Store failed. " . $e->getMessage());
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'فشل حفظ الفيديو: ' . $e->getMessage()]);
        }
    }
    
    public function showPreview()
    {
        if (!$this->surah_id || !$this->background_id || !$this->reciter_id) {
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'يرجى اختيار السورة والخلفية والقارئ أولاً.']);
            return;
        }

        $background = Background::findOrFail($this->background_id);
        $font = \App\Models\Font::findOrFail($this->font_id);
        $verse = \App\Models\Verse::where('surah_id', $this->surah_id)
            ->where('verse_number', $this->start_ayah)
            ->first();

        $verseText = $verse ? $verse->text_uthmani : 'بسم الله الرحمن الرحيم';
        if ($this->show_translation && $verse && $verse->translation_en) {
            $verseText .= "\n(" . $verse->translation_en . ")";
        }

        $this->dispatch('start-preview', [
            'backgroundUrl' => str_starts_with($background->video_path, 'http') 
                ? $background->video_path 
                : \Illuminate\Support\Facades\Storage::url($background->video_path),
            'verseText' => $verseText,
            'aspectRatio' => $this->aspect_ratio,
            'fontName' => $font->font_handle,
            'fontUrl' => $font->url
        ]);
    }
    
    public function deleteVideo(Video $video)
    {
        // Check authorization
        if ($video->user_id !== auth()->id()) {
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'غير مصرح لك بحذف هذا الفيديو.']);
            return;
        }

        try {
            // Delete file if exists
            if ($video->path && \Illuminate\Support\Facades\Storage::disk('public')->exists($video->path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($video->path);
            }

            // Delete record
            $video->delete();

            $this->dispatch('status-update', ['type' => 'success', 'message' => 'تم حذف الفيديو بنجاح.']);
        } catch (\Exception $e) {
            $this->dispatch('status-update', ['type' => 'error', 'message' => 'فشل الحذف: ' . $e->getMessage()]);
        }
    }

    public function render()
    {
        $backgrounds = Background::query()
            ->when($this->search, function($query) {
                $query->where('name_ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name_en', 'like', '%' . $this->search . '%');
            })
            ->paginate(8, ['*'], 'backgroundsPage');

        $selectedSurah = Surah::find($this->surah_id);

        return view('livewire.dashboard.index', [
            'surahs' => Surah::all(),
            'backgrounds' => $backgrounds,
            'videos' => auth()->user() ? auth()->user()->videos()->latest()->take(3)->get() : collect(),
            'reciters' => Reciter::where('is_active', true)->get(),
            'fonts' => \App\Models\Font::where('is_active', true)->get(),
            'ambientSounds' => \App\Models\AmbientSound::where('is_active', true)->get(),
            'max_ayahs' => $selectedSurah ? $selectedSurah->verses_count : 0,
        ]);

    }



}
