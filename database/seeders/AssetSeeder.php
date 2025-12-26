<?php

namespace Database\Seeders;

use App\Models\Font;
use App\Models\AmbientSound;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Fonts
        $fonts = [
            [
                'name' => 'خط أميري',
                'font_handle' => 'Amiri',
                'url' => 'https://fonts.gstatic.com/s/amiri/v26/J7aRnpd8CGxBHpUrtLMA7w.ttf',
            ],
            [
                'name' => 'خط كايرو',
                'font_handle' => 'Cairo',
                'url' => 'https://fonts.gstatic.com/s/cairo/v28/SL3WfB-3CYNAt787bR6cl-Uo.ttf',
            ],
            [
                'name' => 'خط المراعي',
                'font_handle' => 'Almarai',
                'url' => 'https://fonts.gstatic.com/s/almarai/v13/ts0hql09-1-p_LS0AatH_8S8.ttf',
            ],
            [
                'name' => 'خط المسيري',
                'font_handle' => 'El Messiri',
                'url' => 'https://fonts.gstatic.com/s/elmessiri/v18/K607fL6f9Llvst0f_ZOfM9Xv.ttf',
            ],
        ];

        foreach ($fonts as $font) {
            Font::updateOrCreate(['font_handle' => $font['font_handle']], $font);
        }

        // Seed Ambient Sounds
        $sounds = [
            [
                'name' => 'بدون صدى',
                'icon' => '🔇',
                'url' => 'none',
                'default_volume' => 0,
            ],
            [
                'name' => 'صوت المطر',
                'icon' => '🌧️',
                'url' => 'https://www.soundjay.com/nature/sounds/rain-01.mp3',
                'default_volume' => 0.3,
            ],
            [
                'name' => 'صوت الطبيعة',
                'icon' => '🍃',
                'url' => 'https://www.soundjay.com/nature/sounds/forest-wind-01.mp3',
                'default_volume' => 0.2,
            ],
        ];

        foreach ($sounds as $sound) {
            AmbientSound::updateOrCreate(['name' => $sound['name']], $sound);
        }
    }
}
