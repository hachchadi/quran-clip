<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredVideos = \App\Models\Video::where('status', \App\Enums\VideoStatus::COMPLETED)
            ->with(['surah', 'background'])
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('welcome', compact('featuredVideos'));
    }
}
