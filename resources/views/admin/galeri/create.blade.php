@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4 text-gray-800">Tambah Galeri</h1>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Judul -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Judul Galeri</label>
            <input type="text" name="title" class="border border-gray-300 p-2 w-full rounded" required>
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="border border-gray-300 p-2 w-full rounded" placeholder="Tulis deskripsi galeri di sini..."></textarea>
        </div>

        <!-- Foto -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Foto</label>
            <input type="file" name="image" class="border border-gray-300 p-2 w-full rounded" required>
        </div>

        <!-- Kategori -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Kategori</label>
            <select name="kategori_id" class="border border-gray-300 p-2 w-full rounded" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Simpan -->
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
    </form>
</div>
@endsection
