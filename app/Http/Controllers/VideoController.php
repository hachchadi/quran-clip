<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateQuranVideoJob;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'surah_id' => 'required|exists:surahs,id',
            'background_id' => 'required|exists:backgrounds,id',
        ]);

        $video = Video::create([
            'user_id' => auth()->id(),
            'surah_id' => $request->surah_id,
            'background_id' => $request->background_id,
        ]);

        GenerateQuranVideoJob::dispatch($video);

        return back()->with('status', 'Video generation started!');
    }

    public function destroy(Video $video)
    {
        if ($video->user_id !== auth()->id()) {
            abort(403);
        }

        if ($video->path) {
            Storage::disk('public')->delete($video->path);
        }

        $video->delete();

        return back()->with('status', 'Video deleted.');
    }
}
