<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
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
        $publicId = 'jurusan/' . uniqid(); // generate public_id sendiri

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

        // ambil bagian setelah /upload/
        $path = explode("/upload/", $url)[1] ?? null;
        if (!$path) return;

        // buang versi (v1234/...)
        $path = preg_replace('/^v[0-9]+\/(.+)$/', '$1', $path);

        // buang extension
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
        $jurusans = Jurusan::latest()->paginate(10);
        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('admin.jurusan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:4096'
        ]);

        if ($request->hasFile('foto')) {
            $upload = $this->uploadToCloudinary($request->file('foto'));
            $data['foto'] = $upload['secure_url'] ?? null;
        }

        Jurusan::create($data);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:4096'
        ]);

        if ($request->hasFile('foto')) {
            // hapus foto lama (URL → public_id → delete)
            $this->deleteFromCloudinaryByUrl($jurusan->foto);

            $upload = $this->uploadToCloudinary($request->file('foto'));
            $data['foto'] = $upload['secure_url'] ?? null;
        }

        $jurusan->update($data);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil diupdate!');
    }

    public function destroy(Jurusan $jurusan)
    {
        // hapus file cloudinary
        $this->deleteFromCloudinaryByUrl($jurusan->foto);

        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus!');
    }
}
