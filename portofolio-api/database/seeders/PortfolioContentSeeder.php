<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PortfolioContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['PHP', 'pemrograman', 70],
            ['JavaScript', 'pemrograman', 60],
            ['HTML & CSS', 'website', 80],
            ['Laravel', 'website', 65],
            ['Vue.js', 'website', 55],
            ['Aplikasi sederhana', 'aplikasi', 50],
            ['MySQL', 'database', 65],
        ];

        foreach ($skills as [$name, $category, $level]) {
            Skill::query()->updateOrCreate(
                ['name' => $name],
                ['category' => $category, 'level' => $level]
            );
        }

        Project::query()->updateOrCreate(
            ['slug' => 'portofolio-digital'],
            [
                'title' => 'Portofolio Digital',
                'description' => 'Website portofolio yang sedang dikembangkan dengan Nuxt, Vue, Tailwind CSS, dan Laravel.',
                'category' => 'proyek-sekolah',
                'image' => '/projects/portofolio-digital.jpg',
                'tech_stack' => ['Nuxt', 'Vue', 'Tailwind CSS', 'Laravel'],
                'year' => 2026,
            ]
        );

        Project::query()->updateOrCreate(
            ['slug' => 'literastore'],
            [
                'title' => 'LiteraStore',
                'description' => 'Proyek kelas XII berupa web e-commerce buku dengan sisi pengguna dan admin. LiteraStore dirancang dengan tema brutalism yang interaktif, dilengkapi katalog dan pencarian buku, pengelolaan pesanan, pelacakan kurir, serta pembayaran melalui Midtrans.',
                'category' => 'proyek-sekolah',
                'image' => '/projects/literastore.png',
                'tech_stack' => ['Vue.js', 'Laravel', 'Alpine.js', 'Tailwind CSS', 'Midtrans'],
                'year' => 2026,
            ]
        );

        Project::query()->updateOrCreate(
            ['slug' => 'disney-vault'],
            [
                'title' => 'Disney Vault',
                'description' => 'Prototipe simulasi aplikasi mobile menggunakan Flutter untuk menjelajahi 50 karakter Disney dan film, serial TV, atau game yang terkait. Fitur yang ditampilkan mencakup pencarian, filter kategori, pilihan tampilan daftar atau grid, serta daftar favorit.',
                'category' => 'proyek-sekolah',
                'image' => '/projects/disney-vault.png',
                'tech_stack' => ['Flutter', 'Dart'],
                'year' => 2026,
            ]
        );

        Project::query()->updateOrCreate(
            ['slug' => 'cashtrack'],
            [
                'title' => 'CashTrack',
                'description' => 'Proyek kelas XI tahun 2025 berupa aplikasi tracking finansial sederhana. CashTrack membantu mencatat dan mengelola pemasukan serta pengeluaran dengan fitur CRUD transaksi.',
                'category' => 'proyek-sekolah',
                'image' => '/projects/cashtrack.png',
                'tech_stack' => [],
                'year' => 2025,
            ]
        );

        Certificate::query()->updateOrCreate(
            ['title' => 'Assalaam Islamic Super Camp Vol. 2 (2025)'],
            [
                'issuer' => 'Assalaam',
                'type' => 'penghargaan',
                'image' => '/certificates/assalaam-islamic-super-camp-2025.png',
            ]
        );

        Certificate::query()->updateOrCreate(
            ['title' => 'Praktik Kerja Lapangan (PKL) Eksternal'],
            [
                'issuer' => 'Universitas Bhakti Kencana',
                'type' => 'sertifikat',
                'image' => '/certificates/pkl-eksternal-universitas-bhakti-kencana-2026.png',
            ]
        );

        Experience::query()->updateOrCreate(
            [
                'title' => 'Kontributor Komunitas Developer Pelajar',
                'organization' => 'NLFTS',
            ],
            [
                'type' => 'komunitas',
                'description' => 'Pernah terlibat dan berkontribusi bersama komunitas NLFTS dalam membangun platform kolaborasi antarpelajar developer. Saat ini sudah tidak aktif.',
            ]
        );

        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.projects');
        Cache::forget('portfolio.certificates');
        Cache::forget('portfolio.experiences');
    }
}
