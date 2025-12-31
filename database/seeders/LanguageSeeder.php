<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    public function run()
    {
        $languages = [
            [
                'name' => 'English',
                'code' => 'en',
                'native_name' => 'English',
                'is_default' => true,
                'status' => true,
            ],
            [
                'name' => 'বাংলা',
                'code' => 'bn',
                'native_name' => 'বাংলা',
                'is_default' => false,
                'status' => true,
            ],
            [
                'name' => 'Français',
                'code' => 'fr',
                'native_name' => 'Français',
                'is_default' => false,
                'status' => true,
            ],
        ];

        foreach ($languages as $lang) {
            Language::updateOrCreate(
                ['code' => $lang['code']],
                $lang
            );
        }
    }
}
