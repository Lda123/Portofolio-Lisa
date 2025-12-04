<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            // Tech / Programming
            ['name' => 'Python', 'level' => 85, 'category' => 'Data Analytics'],
            ['name' => 'SQL (MySQL)', 'level' => 80, 'category' => 'Data Analytics'],
            ['name' => 'Power BI', 'level' => 85, 'category' => 'Data Analytics'],
            ['name' => 'Microsoft Excel', 'level' => 90, 'category' => 'Data Analytics'],
            
            // Design & UI/UX
            ['name' => 'Figma', 'level' => 95, 'category' => 'UI/UX Design'],
            ['name' => 'Adobe Illustrator', 'level' => 80, 'category' => 'Graphic Design'],
            ['name' => 'Maze', 'level' => 75, 'category' => 'UI/UX Research'],
            
            // Web Development
            ['name' => 'Laravel', 'level' => 80, 'category' => 'Web Development'],
            ['name' => 'HTML & CSS', 'level' => 90, 'category' => 'Web Development'],
            ['name' => 'JavaScript', 'level' => 70, 'category' => 'Web Development'],
        ];

        DB::table('skills')->insert($skills);
    }
}