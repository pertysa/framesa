<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Galeri;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        Galeri::create([
            'judul' => 'Lapangan Sekolah',
            'gambar' => 'lapangan.jpeg',
            'deskripsi' => 'Kegiatan olahraga siswa di lapangan SMKN 4 Bogor.',
        ]);

        Galeri::create([
            'judul' => 'Kegiatan Siswa',
            'gambar' => 'lapangan.jpeg',
            'deskripsi' => 'Siswa berpartisipasi dalam kegiatan ekstrakurikuler.',
        ]);

        Galeri::create([
            'judul' => 'Upacara Bendera',
            'gambar' => 'lapangan.jpeg',
            'deskripsi' => 'Suasana upacara bendera di halaman sekolah.',
        ]);
    }
}
