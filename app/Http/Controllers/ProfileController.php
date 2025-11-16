<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Profil Sekolah
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $profil = [
            'nama' => 'SMKN 4 Bogor',
            'kepala_sekolah' => 'DRS. Mulya Murprihartono',
            'alamat' => 'Jl. Raya Pajajaran No.30, Bogor Tengah, Kota Bogor, Jawa Barat 16128',
            'deskripsi' => 'SMK Negeri 4 Kota Bogor merupakan salah satu Sekolah Menengah Kejuruan unggulan yang berlokasi di Jalan Raya Tajur, Kota Bogor. Sekolah ini berdiri dengan tujuan mencetak lulusan yang terampil, berkarakter, dan siap kerja di dunia industri maupun wirausaha.',
            'kontak' => [
                'email' => 'info@smkn4bogor.sch.id',
                'telepon' => '(0251) 832-1234'
            ],
            'foto' => 'depansmkn4.jpeg' // opsional, kalau mau ditampilkan
        ];

        return view('profil', compact('profil'));
    }
}
