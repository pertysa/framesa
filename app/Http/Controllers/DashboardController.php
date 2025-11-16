<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kategori;
use App\Models\Gallery;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan statistik
     */
    public function index()
    {
        // Hitung total jurusan
        $jurusanCount = Jurusan::count();

        // Hitung total kategori
        $kategoriCount = Kategori::count();

        // Hitung total galeri/foto
        $galleryCount = Gallery::count();

        // Hitung total admin
        $adminCount = User::count();

        // Kirim data ke view dashboard di root views
        return view('dashboard', compact(
            'jurusanCount',
            'kategoriCount',
            'galleryCount',
            'adminCount'
        ));
    }
}
