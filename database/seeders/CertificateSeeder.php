<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('certificates')->insert([
            [
                'title' => 'Intensive Bootcamp Microsoft Excel',
                'issuer' => 'KarirNex',
                'file' => null,
                'credential_url' => 'https://drive.google.com/file/d/1pfoZbi2VJTrLlFZpU1I0yBLrj1-uy74B/view?usp=sharing',
                'issue_date' => '2025-10-24',
            ],
            [
                'title' => 'Mini Bootcamp: Intro to Excel & Career Prospect',
                'issuer' => 'Edspert.id',
                'file' => null,
                'credential_url' => 'https://drive.google.com/file/d/1p8ruBUsmyPz66H0CEz9gbHbv6_f9la7Z/view?usp=sharing', 
                'issue_date' => '2023-10-11',
            ],
            [
                'title' => 'Mini Course: Intro to Data Analytics',
                'issuer' => 'RevoU',
                'file' => null,
                'credential_url' => 'https://drive.google.com/file/d/1F0OYBAYLH7Dq_ufY8Z0hYiknrRNqiWwy/view?usp=sharing',
                'issue_date' => '2023-07-15',
            ],
            [
                'title' => 'Flexible Kickstart Data Science Journey',
                'issuer' => 'Rakamin Academy',
                'file' => null,
                'credential_url' => 'https://drive.google.com/file/d/1m05mtEUB-UbdjVVNlJy9wYeyDy-3kYVc/view?usp=sharing',
                'issue_date' => '2023-07-20',
            ],
            [
                'title' => 'Basic Finance & Accounting',
                'issuer' => 'MySkill.id',
                'file' => null,
                'credential_url' => 'https://drive.google.com/file/d/19QTQ-e1xjO2QHOxeNFWAQY7aDAnOWgdv/view?usp=sharing',
                'issue_date' => '2023-05-10',
            ],
        ]);
    }
}