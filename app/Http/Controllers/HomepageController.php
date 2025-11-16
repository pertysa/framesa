<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homepage;
use App\Models\Jurusan;
use App\Models\Gallery;
use App\Models\Kategori;

class HomepageController extends Controller
{
    /**
     * 🏠 Tampilkan halaman utama (untuk user)
     */
    public function index()
    {
        $homepage = Homepage::first();
        $jurusans = Jurusan::all();
        $gallery = Gallery::latest()->take(10)->get();

        // 🔹 Ambil semua kategori beserta jumlah foto
        $kategoris = Kategori::withCount('galleries')->get();

        // 🔹 Deskripsi kategori (bisa kamu ubah sesuka kamu)
        $deskripsiKategori = [
            'Kegiatan' => 'Dokumentasi kegiatan seru dan kreatif di SMKN 4 Bogor!',
            'Prestasi' => 'Kumpulan prestasi membanggakan dari siswa-siswi terbaik kami!',
            'Ekstrakurikuler' => 'Berbagai kegiatan ekskul seru untuk mengembangkan bakat dan minat siswa!',
        ];

        return view('home', compact(
            'homepage', 'jurusans', 'gallery', 'kategoris', 'deskripsiKategori'
        ));
    }

    /**
     * 📸 Tampilkan galeri berdasarkan kategori (untuk halaman publik)
     */
    public function showGalleryByCategory($id)
    {
        $kategori = Kategori::with('galleries')->find($id);

        if (!$kategori) {
            abort(404, 'Kategori tidak ditemukan');
        }

        $galleries = $kategori->galleries ?? collect();

        return view('galeri.category', compact('kategori', 'galleries'));
    }

    /**
     * 💙 Tampilkan halaman kategori untuk bagian Admin
     */
    public function showCategory($id)
    {
        $kategori = Kategori::findOrFail($id);
        $allCategories = Kategori::all();
        $photos = Gallery::where('kategori_id', $id)->get();

        return view('admin.category', compact('kategori', 'allCategories', 'photos'));
    }
}
