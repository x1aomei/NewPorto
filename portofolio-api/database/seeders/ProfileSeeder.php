<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Haitsam Haidar',
                'major' => 'Rekayasa Perangkat Lunak — SMK Assalaam Bandung',
                'tagline' => 'Siswa RPL yang gemar membangun website dan software — dari ide sederhana menjadi solusi digital yang berguna.',
                'bio' => 'Siswa kelas XII SMK Assalaam Bandung yang tertarik pada teknologi digital.',
                'education' => ['SDN Cangkuang 6', 'MTs Persis 30', 'SMK Assalaam Bandung'],
                'interest' => 'Teknologi digital',
                'talent' => 'Membuat website dan software',
                'ambition' => 'Menjadi software engineer',
            ]
        );

        Cache::forget('portfolio.profile');
    }
}
