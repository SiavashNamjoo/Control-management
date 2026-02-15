<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class PageTextSeeder extends Seeder
{
    /** Default page text keys and placeholder values */
    public function run(): void
    {
        $texts = [
            'page_home_hero_title' => 'Welcome to Our Site',
            'page_home_hero_subtitle' => 'Your subtitle here',
            'page_home_intro' => 'Introduction text for the home page.',
            'page_about_intro' => 'About us section text.',
            'page_contact_intro' => 'Get in touch with us.',
        ];

        foreach ($texts as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => 'string']
            );
        }
    }
}
