<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReciterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reciters = [
            ['identifier' => 'Alafasy_128kbps', 'name' => 'مشاري راشد العفاسي', 'bit_rate' => '128kbps'],
            ['identifier' => 'Abdurrahmaan_As-Sudais_192kbps', 'name' => 'عبد الرحمن السديس', 'bit_rate' => '192kbps'],
            ['identifier' => 'Abdul_Basit_Murattal_192kbps', 'name' => 'عبد الباسط عبد الصمد (ترتيل)', 'bit_rate' => '192kbps'],
            ['identifier' => 'Abdul_Basit_Mujawwad_128kbps', 'name' => 'عبد الباسط عبد الصمد (تجويد)', 'bit_rate' => '128kbps'],
            ['identifier' => 'Minshawi_Murattal_128kbps', 'name' => 'المنشاوي (ترتيل)', 'bit_rate' => '128kbps'],
            ['identifier' => 'Minshawi_Mujawwad_128kbps', 'name' => 'المنشاوي (تجويد)', 'bit_rate' => '128kbps'],
            ['identifier' => 'Ahmed_ibn_Ali_al-Ajmy_128kbps', 'name' => 'أحمد العجمي', 'bit_rate' => '128kbps'],
            ['identifier' => 'Mahir_Al_Muayqali_128kbps', 'name' => 'ماهر المعيقلي', 'bit_rate' => '128kbps'],
            ['identifier' => 'Saood_ash-Shuraym_128kbps', 'name' => 'سعود الشريم', 'bit_rate' => '128kbps'],
            ['identifier' => 'Hani_Rifai_192kbps', 'name' => 'هاني الرفاعي', 'bit_rate' => '192kbps'],
            ['identifier' => 'Abu_Bakr_Ash-Shaatree_128kbps', 'name' => 'أبو بكر الشاطري', 'bit_rate' => '128kbps'],
        ];

        foreach ($reciters as $reciter) {
            \App\Models\Reciter::updateOrCreate(['identifier' => $reciter['identifier']], $reciter);
        }
    }

}
