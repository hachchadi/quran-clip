<?php

namespace Database\Seeders;

use App\Models\Verse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class VerseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $responseAr = Http::get('https://cdn.jsdelivr.net/npm/quran-json@3.1.2/dist/quran.json');
        $quranAr = $responseAr->json();

        $responseEn = Http::get('https://cdn.jsdelivr.net/npm/quran-json@3.1.2/dist/quran_en.json');
        $quranEn = $responseEn->json();

        foreach ($quranAr as $index => $surahData) {
            $enVerses = $quranEn[$index]['verses'] ?? [];
            
            foreach ($surahData['verses'] as $vIndex => $verseData) {
                Verse::updateOrCreate(
                    [
                        'surah_id' => $surahData['id'],
                        'verse_number' => $verseData['id'],
                    ],
                    [
                        'text_uthmani' => $verseData['text'],
                        'text_simple' => $verseData['text'], 
                        'translation_en' => $enVerses[$vIndex]['translation'] ?? null,
                    ]
                );
            }
        }
    }
}
