<?php

namespace Database\Seeders;

use App\Models\Surah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SurahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $response = Http::get('https://cdn.jsdelivr.net/npm/quran-json@3.1.2/dist/quran.json');
        $quran = $response->json();

        foreach ($quran as $surahData) {
            Surah::create([
                'id' => $surahData['id'],
                'name_ar' => $surahData['name'],
                'name_en' => $surahData['transliteration'],
                'verses_count' => count($surahData['verses']),
                'slug' => Str::slug($surahData['transliteration']),
            ]);
        }
    }
}
