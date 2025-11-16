<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tentang;

class TentangSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk mengisi data awal tabel 'tentangs'.
     */
    public function run(): void
    {
        Tentang::create([
            'deskripsi' => 'SMKN 4 Bogor adalah salah satu sekolah kejuruan unggulan di Kota Bogor yang berfokus pada pengembangan keterampilan teknologi dan kewirausahaan. Sekolah ini memiliki berbagai jurusan seperti PPLG, TKJ, DKV, dan lainnya yang bertujuan menyiapkan siswa menghadapi dunia industri dan digital.',
        ]);
    }
}
