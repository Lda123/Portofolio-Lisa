<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin Dulu
        $user = User::create([
            'name' => 'Lisa Dwi Anggraini', // Ganti dengan nama aslimu
            'email' => 'dwiang2121@gmail',
            'password' => bcrypt('password'),
        ]);

        // 2. Panggil Seeder Lainnya
        $this->call([
            ProfileSeeder::class,
            SkillSeeder::class,
            ExperienceSeeder::class,
            ProjectSeeder::class, // Screenshots dibuat di dalam sini atau terpisah
            CertificateSeeder::class,
            SettingSeeder::class,
        ]);
    }
}