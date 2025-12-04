<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('profiles')->insert([
            'user_id' => 1, // Asumsi ID user pertama
            'full_name' => 'Lisa Dwi Anggraini',
            'headline' => 'UI/UX Designer & Data Analyst | Information Systems Student',
            'bio' => "Sebagai seorang Mahasiswi Sistem Informasi, saya menerapkan pendekatan 'Data-Driven Design' dalam setiap solusi digital untuk menyelaraskan estetika UI/UX dengan wawasan analitis mendalam. Saya memiliki pengalaman luas yang mencakup pengembangan full-stack web, perancangan prototipe aplikasi, hingga visualisasi data strategis.",
            'photo' => 'profile.jpg', // Pastikan file ada di storage
            'job_title' => 'UI/UX Designer & Data Analyst',
            'location' => 'Surabaya, Indonesia',
            'email' => 'dwiang212@gmail.com',
            'phone' => '+62 895-3951-49770',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}