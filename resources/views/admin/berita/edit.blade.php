<!-- resources/views/admin/berita/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="bg-yellow-600 text-white py-6 text-center shadow-md">
    <h1 class="text-3xl font-bold">✏️ Edit Berita</h1>
</div>

<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-xl">
    <form action="{{ route('admin.berita.update', $beritum->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Judul Berita -->
        <div>
            <label for="judul" class="block text-gray-700 font-semibold mb-2">Judul Berita</label>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $beritum->judul) }}" required
                   class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-yellow-500">
        </div>

        <!-- Isi Berita -->
        <div>
            <label for="konten" class="block text-gray-700 font-semibold mb-2">Isi Berita</label>
            <textarea name="konten" id="konten" rows="8"
                      class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-yellow-500"
                      required>{{ old('konten', $beritum->konten) }}</textarea>
        </div>

        <!-- Preview Gambar Lama -->
        @if($beritum->gambar)
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Gambar Saat Ini</label>
            <img src="{{ asset('storage/' . $beritum->gambar) }}" alt="Gambar Berita" class="w-full h-64 object-cover rounded-lg shadow-md">
        </div>
        @endif

        <!-- Upload Gambar Baru -->
        <div>
            <label for="gambar" class="block text-gray-700 font-semibold mb-2">Ganti Gambar</label>
            <input type="file" name="gambar" id="gambar"
                   class="w-full border-gray-300 rounded-lg p-2 shadow-sm focus:ring-2 focus:ring-yellow-500">
            <p class="text-gray-500 text-sm mt-1">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>

        <!-- Deskripsi Singkat -->
        <div>
            <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi Singkat</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                      class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-yellow-500"
                      placeholder="Contoh: Berita singkat ini akan muncul di halaman depan">{{ old('deskripsi', $beritum->deskripsi) }}</textarea>
        </div>

        <!-- Tombol -->
        <div class="text-right">
            <a href="{{ route('admin.berita.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg mr-2 hover:bg-gray-400 transition">
                Batal
            </a>
            <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-400 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
