<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            // 1. PT. Otak Kanan (Start: Aug 2025)
            [
                'company' => 'PT. Otak Kanan',
                'role' => 'UI/UX Designer Intern',
                'start_date' => '2025-08-11',
                'end_date' => '2025-11-29',
                'description' => 'Mendesain antarmuka aplikasi mobile ToDo List dan website SIORE (ERP HR Management) yang intuitif, memastikan 100% kepatuhan lisensi aset serta menerapkan standar alur kerja industri.',
            ],
            // 2. Organisasi Edukasi Nusajar (Start: Feb 2025)
            [
                'company' => 'Organisasi Edukasi Nusajar',
                'role' => 'Penanggung Jawab Creative',
                'start_date' => '2025-02-01',
                'end_date' => null, // null = Sekarang
                'description' => 'Memimpin strategi visual yang berhasil meningkatkan konsistensi branding hingga 80% dan mengelola jadwal konten rutin guna mencapai target pertumbuhan 1.000 followers.',
            ],
            // 3. College Bowl 2024 (Start: Mar 2024)
            [
                'company' => 'College Bowl 2024 - AAFI Indonesia',
                'role' => 'Staff Divisi Creative Design',
                'start_date' => '2024-03-01',
                'end_date' => '2024-06-30',
                'description' => 'Mendesain materi promosi visual (Poster, Header, Bumper) yang menjaga konsistensi brand serta mendukung publikasi live report turnamen secara tepat waktu.',
            ],
            // 4. Freelance (Start: Dec 2023)
            [
                'company' => 'Freelance',
                'role' => 'Graphic Designer',
                'start_date' => '2023-12-01',
                'end_date' => null, // null = Sekarang
                'description' => 'Memproduksi 20+ desain konten/bulan yang sukses meningkatkan engagement audiens sebesar 25% untuk Laoban Surabaya, serta menangani berbagai proyek grafis digital & cetak.',
            ],
            // 5. Event Internal Kampus UPN (Start: Nov 2023)
            [
                'company' => 'Event Internal Kampus - UPN “Veteran” Jatim',
                'role' => 'Staff Divisi PDD',
                'start_date' => '2023-11-01',
                'end_date' => '2024-09-30',
                'description' => 'Meningkatkan visual engagement sebesar 20% melalui pengelolaan desain feed Instagram dan materi promosi menyeluruh untuk 4 event internal kampus.',
            ],
            // 6. TFEST SMAN 20 (Start: Apr 2022)
            [
                'company' => 'TFEST - SMAN 20 Surabaya',
                'role' => 'Staff Divisi Humas',
                'start_date' => '2022-04-01',
                'end_date' => '2022-07-31',
                'description' => 'Meningkatkan jangkauan promosi via 10+ konten TikTok dan mengelola koordinasi talent sebagai Liaison Officer (LO) untuk memastikan kelancaran partisipasi pengisi acara.',
            ],
            // 7. Classmeet x Rujak Uleg (Start: Apr 2022)
            [
                'company' => 'Classmeet x Rujag Uleg - SMAN 20 Surabaya',
                'role' => 'Penanggung Jawab Divisi Acara',
                'start_date' => '2022-04-01',
                'end_date' => '2022-06-30',
                'description' => 'Mengkoordinasikan teknis 5 mata lomba dan memimpin sosialisasi aturan kepada 20+ peserta guna memastikan kelancaran operasional seluruh rangkaian acara.',
            ],
            // 8. TWELLO 2022 (Start: Dec 2021)
            [
                'company' => 'TWELLO 2022 - SMAN 20 Surabaya',
                'role' => 'Bendahara',
                'start_date' => '2021-12-01',
                'end_date' => '2022-03-31',
                'description' => 'Mengelola perencanaan dan arus kas anggaran senilai Rp21.000.000, serta menyusun laporan pertanggungjawaban keuangan yang akurat dan transparan.',
            ],
            // 9. TWELLO 2021 (Start: Dec 2020)
            [
                'company' => 'TWELLO 2021 - SMAN 20 Surabaya',
                'role' => 'Staff Divisi Keuangan',
                'start_date' => '2020-12-01',
                'end_date' => '2021-03-31',
                'description' => 'Mengelola dana usaha Rp3.180.000+ dan berhasil menjalin kerja sama sponsorship dengan 4+ mitra strategis (termasuk Faber-Castell & TRI).',
            ],
            // 10. MPK SMA 20 (Start: Jul 2020)
            [
                'company' => 'Majelis Perwakilan Kelas (MPK) - SMAN 20 Surabaya',
                'role' => 'Badan Pengurus Harian',
                'start_date' => '2020-07-01',
                'end_date' => '2022-07-31',
                'description' => 'Mengelola kas organisasi senilai Rp5.000.000 serta menyusun 3+ proposal kegiatan dan 5+ dokumen administrasi untuk mendukung kelancaran program kerja.',
            ],
        ];

        DB::table('experiences')->insert($experiences);
    }
}