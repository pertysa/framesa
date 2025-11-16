<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Foto;

class FotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Foto::create([
            'judul' => 'Karya Siswa 1',
            'deskripsi' => 'Contoh karya siswa SMKN4',
            'path' => 'example1.jpg'
        ]);

        Foto::create([
            'judul' => 'Karya Siswa 2',
            'deskripsi' => 'Contoh karya siswa SMKN4',
            'path' => 'example2.jpg'
        ]);
    }
}
