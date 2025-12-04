<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // DATA ANALYST PROJECTS
        // ==========================================

        // 1. KarirNex Dashboard
        $p1 = DB::table('projects')->insertGetId([
            'title' => 'E-Commerce Sales Dashboard KarirNex',
            'slug' => Str::slug('E-Commerce Sales Dashboard KarirNex'),
            'short_desc' => 'Analisis 2.000 transaksi via Excel Dashboard mengungkap dominasi pelanggan perempuan (80%).',
            'description' => 'Menganalisis ±2.000 transaksi senilai Rp322 juta via Excel Dashboard yang mengungkap dominasi pelanggan perempuan (80%) dan tingkat penyelesaian 75%. Temuan ini menyoroti bulan Mei sebagai puncak tren penjualan tertinggi untuk acuan strategi.',
            'thumbnail' => 'projects/karirnex-thumb.png',
            'category' => 'Data Analyst',
            'tech_stack' => 'Microsoft Excel, Pivot Table, Data Cleaning',
            'link_demo' => 'https://docs.google.com/spreadsheets/d/1mw4xNSWLjxjx2H-qO4pyRncxPGA9cbgq/edit?usp=sharing&ouid=112515625440862409246&rtpof=true&sd=true',
            'link_github' => null,
            'created_at' => '2025-10-24',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p1, 'path' => 'projects/karirnex-1.png', 'caption' => 'Dashboard Overview'],
            ['project_id' => $p1, 'path' => 'projects/karirnex-2.png', 'caption' => 'Sales Trend Analysis'],
        ]);

        // 2. Superstore Sales (Power BI)
        $p2 = DB::table('projects')->insertGetId([
            'title' => 'Sales Performance & Forecast Analysis',
            'slug' => Str::slug('Sales Performance & Forecast Analysis'),
            'short_desc' => 'Dashboard Power BI memvisualisasikan penjualan $992 juta dan prediksi tren.',
            'description' => 'Menganalisis 4 tahun data ritel via dashboard Power BI yang mencatat total penjualan $992 juta dan rata-rata harian $807 ribu dari 9.794 produk. Visualisasi ini menyajikan prediksi tren 1 tahun ke depan untuk mendukung rekomendasi strategis berbasis data.',
            'thumbnail' => 'projects/superstore-thumb.png',
            'category' => 'Data Analyst',
            'tech_stack' => 'Power BI, DAX, Data Modeling',
            'link_demo' => 'https://drive.google.com/file/d/1PsFo7amzkoR5QDfGej3ZTQAfmrt8OESK/view?usp=sharing',
            'link_github' => null,
            'created_at' => '2025-06-25',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p2, 'path' => 'projects/superstore-1.png', 'caption' => 'Sales Forecast Dashboard'],
            ['project_id' => $p2, 'path' => 'projects/superstore-2.png', 'caption' => 'Product Performance View'],
        ]);

        // 3. Customer Segmentation (Python)
        $p3 = DB::table('projects')->insertGetId([
            'title' => 'Optimasi Campaign Marketing Data',
            'slug' => Str::slug('Optimasi Campaign Marketing Data'),
            'short_desc' => 'Clustering Analysis menggunakan Python & SHAP Values.',
            'description' => 'Menerapkan analisis Clustering dengan Python untuk segmentasi pelanggan yang mengungkap karakteristik dan potensi profit maksimal. Identifikasi menunjukkan segmen Loyal Members dan High Spenders sebagai target prioritas dengan probabilitas keberhasilan tertinggi (Score > 0.15).',
            'thumbnail' => 'projects/python-clustering-thumb.png',
            'category' => 'Data Analyst',
            'tech_stack' => 'Python, Pandas, Scikit-Learn, SHAP',
            'link_demo' => null,
            'link_github' => 'https://github.com/Lda123/Campaign.git',
            'created_at' => '2025-01-19',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p3, 'path' => 'projects/clustering-1.png', 'caption' => 'SHAP Value Analysis Chart'],
            ['project_id' => $p3, 'path' => 'projects/clustering-2.png', 'caption' => 'Customer Segments Plot'],
        ]);

        // 4. HTM Analyst Dashboard (Startoops) - NEW
        $p4 = DB::table('projects')->insertGetId([
            'title' => 'HTM Analyst Dashboard',
            'slug' => Str::slug('HTM Analyst Dashboard'),
            'short_desc' => 'Analisis preferensi talent: Dominasi kebutuhan Soft Skill (63,3%).',
            'description' => 'Menganalisis preferensi pengembangan diri talenta yang mengungkap dominasi kebutuhan Soft Skill (63,3%) dibandingkan kemampuan teknis. Berdasarkan tingginya permintaan metode Hands-on Training dari segmen mahasiswa (75,5%), hasil analisis ini diformulasikan menjadi rekomendasi strategi program pelatihan nasional.',
            'thumbnail' => 'projects/htm-thumb.png',
            'category' => 'Data Analyst',
            'tech_stack' => 'Google Sheets, Data Visualization, Survey Analysis',
            'link_demo' => 'https://docs.google.com/spreadsheets/d/1lH0kTdNCfefCArXgsX5hMyARQZBNbZYXyueQ1Cf1gGM/edit?usp=sharing', // Masukkan link jika ada
            'link_github' => null,
            'created_at' => '2024-02-18',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p4, 'path' => 'projects/htm-1.png', 'caption' => 'Talent Preference Chart'],
            ['project_id' => $p4, 'path' => 'projects/htm-2.png', 'caption' => 'Training Method Analysis'],
        ]);

        // ==========================================
        // UI/UX & WEB DEVELOPMENT PROJECTS
        // ==========================================

        // 5. SIORE HR System (UI/UX)
        $p5 = DB::table('projects')->insertGetId([
            'title' => 'SIORE - HR Management System',
            'slug' => Str::slug('SIORE HR Management System'),
            'short_desc' => 'Redefining HR Workflow: 4 modul utama dalam 30+ antarmuka intuitif.',
            'description' => 'Merancang 30+ antarmuka intuitif yang mengintegrasikan 4 modul inti HR (Employee, Attendance, Payroll, Project), berhasil menyederhanakan navigasi sistem dan memangkas waktu akses data karyawan hingga 40%.',
            'thumbnail' => 'projects/siore-thumb.png',
            'category' => 'UI/UX Design',
            'tech_stack' => 'Figma, Maze, Prototyping',
            'link_demo' => '#', // Link Figma bisa ditaruh sini
            'link_github' => null,
            'created_at' => '2025-08-01', // Estimasi tanggal magang
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p5, 'path' => 'projects/siore-1.png', 'caption' => 'Employee Module Interface'],
            ['project_id' => $p5, 'path' => 'projects/siore-2.png', 'caption' => 'Payroll & Attendance Screens'],
        ]);

        // 6. DengueCare (Fullstack - Web Dev & Design) - GABUNGAN
        $p6 = DB::table('projects')->insertGetId([
            'title' => 'DengueCare Integrated System',
            'slug' => Str::slug('DengueCare Integrated System'),
            'short_desc' => 'Sistem Fullstack Laravel dengan pendekatan Human-Centered Design.',
            'description' => 'Mengembangkan website full-stack menggunakan framework Laravel dengan arsitektur User Roles dinamis (Warga, Kader, Admin) yang terintegrasi database MySQL. Proyek ini mencakup perancangan UI/UX berbasis Human-Centered Design dan metode Agile Scrum untuk memastikan strategi Go-To-Market yang scalable.',
            'thumbnail' => 'projects/dengue-thumb.png',
            'category' => 'Web Development',
            'tech_stack' => 'Laravel, MySQL, Bootstrap, Figma, Agile Scrum',
            'link_demo' => '#',
            'link_github' => 'https://github.com/Lda123/DengueCare-laravel.git',
            'created_at' => '2025-06-01',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p6, 'path' => 'projects/dengue-1.png', 'caption' => 'Landing Page Design vs Code'],
            ['project_id' => $p6, 'path' => 'projects/dengue-2.png', 'caption' => 'Admin Dashboard Interface'],
        ]);

        // 7. Artama Laundry (UI/UX) - NEW
        $p7 = DB::table('projects')->insertGetId([
            'title' => 'Artama Laundry Mobile App',
            'slug' => Str::slug('Artama Laundry Mobile App'),
            'short_desc' => 'Desain aplikasi laundry service berbasis analisis kebutuhan Waterfall.',
            'description' => 'Melakukan analisis kebutuhan sistem dengan pendekatan Waterfall (DFD, Use Case, Class Diagram) untuk merancang antarmuka aplikasi mobile layanan laundry. Hasil desain berfokus pada efisiensi operasional dan pengalaman user-friendly bagi mitra toko.',
            'thumbnail' => 'projects/artama-thumb.png',
            'category' => 'UI/UX Design',
            'tech_stack' => 'Figma, Draw.io, DFD/UML Modeling',
            'link_demo' => 'https://www.figma.com/proto/3qvxL9xBK8AWEaQN4IAssS/Project?page-id=1225%3A5153&node-id=1737-4&viewport=0%2C600%2C0.16&t=Z0qssWdvGuOHEXue-1&scaling=scale-down&content-scaling=fixed&starting-point-node-id=1737%3A4', 
            'link_github' => null,
            'created_at' => '2024-09-01',
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p7, 'path' => 'projects/artama-1.png', 'caption' => 'Mobile App Wireframes'],
            ['project_id' => $p7, 'path' => 'projects/artama-2.png', 'caption' => 'High Fidelity Prototypes'],
        ]);

        // 8. TodoHabit (UI/UX) - NEW ADDITION
        $p8 = DB::table('projects')->insertGetId([
            'title' => 'TodoHabit Mobile App',
            'slug' => Str::slug('TodoHabit Mobile App'),
            'short_desc' => 'Aplikasi produktivitas untuk manajemen tugas harian dan membangun kebiasaan positif.',
            'description' => 'TodoHabit adalah aplikasi mobile yang dirancang untuk membantu pengguna mengatur aktivitas harian dan membangun kebiasaan positif melalui pengalaman pengguna yang intuitif. Fitur utamanya mencakup Manajemen Tugas Harian untuk organisasi yang efisien, Pelacakan Kebiasaan untuk mencatat rutinitas, Reminder & Notifikasi tepat waktu, serta Progress Overview untuk memantau ringkasan produktivitas harian dan mingguan.',
            'thumbnail' => 'projects/todohabit-thumb.png',
            'category' => 'UI/UX Design',
            'tech_stack' => 'Figma, User Flow, Wireframing, Prototyping',
            'link_demo' => 'https://www.figma.com/proto/DlHmzgt1vey1a3pLBZVLFm/Magang-UI-UX?page-id=398%3A501&node-id=730-3849&viewport=533%2C538%2C0.22&t=WbOyLTcFRZgTVyPR-1&scaling=scale-down&content-scaling=fixed&starting-point-node-id=405%3A218', // Masukkan link Figma/Prototype jika ada
            'link_github' => null,
            'created_at' => '2025-09-15', // Estimasi tanggal (setelah Artama/SIORE)
        ]);

        DB::table('project_screenshots')->insert([
            ['project_id' => $p8, 'path' => 'projects/todohabit-1.png', 'caption' => 'Task Management & Habit Tracker Interface'],
            ['project_id' => $p8, 'path' => 'projects/todohabit-2.png', 'caption' => 'Progress Overview Dashboard'],
        ]);
    }
}