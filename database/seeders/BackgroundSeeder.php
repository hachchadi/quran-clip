<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use App\Models\Background;

class BackgroundSeeder extends Seeder
{
    public function run()
    {
        $apiKey = 'Zt4wsyQgZSHUcvak9HFM0tSsfPD2YVUzz90XCb7UYkgNuZTOGuy2Lz9Z'; // ⚠️ https://www.pexels.com/api/

        $queries = [
            'sunset nature' => 'طبيعة الغروب',
            'ocean waves' => 'أمواج المحيط',
            'forest trees' => 'أشجار الغابة',
            'mountain sky' => 'سماء الجبال',
            'rain clouds' => 'غيوم المطر',
            'night stars' => 'نجوم الليل',
            'desert dunes' => 'كثبان صحراوية',
            'waterfall nature' => 'شلالات طبيعية',
            'cloudy sky' => 'سماء غائمة',
            'spring flowers' => 'زهور الربيع',
            'deep space' => 'الفضاء العميق',
            'moon night' => 'القمر في الليل',
            'calm sea' => 'بحر هادئ',
            'winter snow' => 'ثلوج الشتاء',
            'underwater ocean' => 'تحت أعماق البحر',
            'galaxy nebula' => 'مجرة وسديم',
            'foggy forest' => 'غابة ضبابية',
            'river flow' => 'جريان النهر',
            'aurora borealis' => 'شفق قطبي',
            'lightning storm' => 'عاصفة برق',
        ];

        foreach ($queries as $query => $nameAr) {
            $response = Http::withHeaders([
                'Authorization' => $apiKey
            ])->get('https://api.pexels.com/videos/search', [
                'query' => $query,
                'per_page' => 15,
                'orientation' => 'landscape',
            ]);

            $data = $response->json();

            if (!empty($data['videos'])) {
                foreach ($data['videos'] as $video) {
                    $videoFile = collect($video['video_files'])
                        ->where('width', '>=', 1280)
                        ->sortBy('width')
                        ->first() ?? collect($video['video_files'])->sortByDesc('width')->first();

                    if (!$videoFile) continue;

                    Background::updateOrCreate(
                        ['video_path' => $videoFile['link']],
                        [
                            'name_en' => ucwords($query),
                            'name_ar' => $nameAr,
                            'thumbnail' => $video['image'],
                            'duration_sec' => (int)$video['duration'],
                        ]
                    );
                }
            }
        }
    }
}