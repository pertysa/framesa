<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Homepage;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Homepage::create([
            'title' => 'Selamat Datang di Gallery SMKN4',
            'content' => 'Lihat karya dan prestasi siswa kami.',
            'image' => null // nanti bisa diupdate oleh admin
        ]);
    }
}
