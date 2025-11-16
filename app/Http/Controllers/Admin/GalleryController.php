<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Kategori;

class GalleryController extends Controller
{
    private $cloudName;
    private $apiKey;
    private $apiSecret;

    public function __construct()
    {
        $this->cloudName = env('CLOUDINARY_CLOUD_NAME');
        $this->apiKey = env('CLOUDINARY_API_KEY');
        $this->apiSecret = env('CLOUDINARY_API_SECRET');
    }

    private function uploadToCloudinary($file)
    {
        $timestamp = time();
        $publicId = 'galeri/' . uniqid();

        $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$this->apiSecret}");
        $url = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/upload";

        $post = [
            'file' => curl_file_create(
                $file->getRealPath(),
                $file->getClientMimeType(),
                $file->getClientOriginalName()
            ),
            'api_key' => $this->apiKey,
            'timestamp' => $timestamp,
            'public_id' => $publicId,
            'signature' => $signature
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    private function deleteFromCloudinaryByUrl($url)
    {
        if (!$url) return;

        $path = explode("/upload/", $url)[1] ?? null;
        if (!$path) return;

        $path = preg_replace('/^v[0-9]+\/(.+)$/', '$1', $path);
        $publicId = preg_replace('/\.[^.]+$/', '', $path);

        $timestamp = time();
        $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$this->apiSecret}");

        $deleteUrl = "https://api.cloudinary.com/v1_1/{$this->cloudName}/image/destroy";

        $post = [
            'public_id' => $publicId,
            'api_key' => $this->apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $deleteUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        curl_close($ch);
    }

    public function index()
    {
        $galleries = Gallery::with('kategori')->latest()->paginate(12);
        $kategoris = Kategori::all();
        return view('admin.galeri.index', compact('galleries', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.galeri.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $upload = $this->uploadToCloudinary($request->file('image'));

        Gallery::create([
            'title' => $request->title,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'image' => $upload['secure_url'] ?? null,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function edit(Gallery $gallery)
    {
        $kategoris = Kategori::all();
        return view('admin.galeri.edit', compact('gallery', 'kategoris'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('image')) {
            $this->deleteFromCloudinaryByUrl($gallery->image);

            $upload = $this->uploadToCloudinary($request->file('image'));
            $data['image'] = $upload['secure_url'] ?? null;
        }

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Galeri berhasil diupdate!');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteFromCloudinaryByUrl($gallery->image);

        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Galeri berhasil dihapus!');
    }

    public function showPublic($id)
    {
        $kategori = Kategori::with('galleries')->findOrFail($id);
        $allCategories = Kategori::all();
        $photos = $kategori->galleries;

        return view('gallery.category', compact('kategori', 'photos', 'allCategories'));
    }

    public function indexPublic()
    {
        $gallery = Gallery::latest()->paginate(12);
        $kategoris = Kategori::all();
        return view('home', compact('gallery', 'kategoris'));
    }
}
