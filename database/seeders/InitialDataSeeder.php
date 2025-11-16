<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Homepage;
use App\Models\VisiMisi;
use App\Models\Jurusan;
use App\Models\Ekstrakurikuler;
use App\Models\Event;
use App\Models\Kontak;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        Homepage::create([
            'title' => 'Selamat Datang di Gallery SMKN4',
            'content' => 'Lihat karya dan prestasi siswa kami.',
            'image' => null
        ]);

        VisiMisi::insert([
            ['judul'=>'Visi','deskripsi'=>'Menjadi sekolah unggul berstandar nasional dan internasional.'],
            ['judul'=>'Misi','deskripsi'=>'1. Meningkatkan kualitas pendidikan. 2. Mengembangkan karakter siswa. 3. Menumbuhkan kreativitas.']
        ]);

        Jurusan::insert([
            ['nama'=>'Teknik Komputer Jaringan'],
            ['nama'=>'Rekayasa Perangkat Lunak'],
            ['nama'=>'Multimedia'],
            ['nama'=>'Akuntansi']
        ]);

        Ekstrakurikuler::insert([
            ['nama'=>'Pramuka'],
            ['nama'=>'Futsal'],
            ['nama'=>'Paduan Suara'],
            ['nama'=>'Robotik']
        ]);

        Event::insert([
            ['judul'=>'Pentas Seni','tanggal'=>'2025-12-01'],
            ['judul'=>'Lomba Robotik','tanggal'=>'2025-11-15']
        ]);

        Kontak::create([
            'alamat'=>'Jl. Pendidikan No. 4, Kota SMKN',
            'telepon'=>'021-12345678',
            'email'=>'info@smkn4.sch.id'
        ]);
    }
}
