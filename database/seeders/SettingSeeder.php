<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'MyPortfolio'],
            ['key' => 'site_description', 'value' => 'Portfolio of a UI/UX Designer & Data Analyst'],
            ['key' => 'hero_title', 'value' => "Hi, I'm a Data-Driven Designer"],
            ['key' => 'hero_subtitle', 'value' => 'Merging Creative Design with Analytical Insight.'],
            ['key' => 'social_linkedin', 'value' => 'https://www.linkedin.com/in/lisadwianggraini'],
            ['key' => 'social_github', 'value' => 'https://github.com/Lda123'],
            ['key' => 'social_instagram', 'value' => 'https://www.instagram.com/lisaadwi_06?igsh=cHEwYmk1a3VxYTBn&utm_source=qr'],
            ['key' => 'social_behance', 'value' => 'https://behance.net/username'],
            ['key' => 'contact_email', 'value' => 'dwiang2121@gmail.com'],
        ];

        DB::table('settings')->insert($settings);
    }
}