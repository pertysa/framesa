@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Jurusan</h1>

    <form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block font-semibold text-gray-700 mb-2">Nama Jurusan</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $jurusan->nama) }}"
                   class="border border-gray-300 rounded-lg p-3 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none" 
                   placeholder="Masukkan nama jurusan..." required>
        </div>

        <div>
            <label for="deskripsi" class="block font-semibold text-gray-700 mb-2">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" 
                      class="border border-gray-300 rounded-lg p-3 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none" 
                      placeholder="Tulis deskripsi jurusan...">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="foto" class="block font-semibold text-gray-700 mb-2">Foto</label>
            <input type="file" name="foto" id="foto" 
                   class="border border-gray-300 rounded-lg p-3 w-full focus:ring-2 focus:ring-blue-400 focus:outline-none">
            @if($jurusan->foto)
                <img src="{{ $jurusan->foto }}" class="h-24 mt-2">
            @endif
        </div>

        <div class="text-center">
            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                Update
            </button>
            <a href="{{ route('admin.jurusan.index') }}" 
               class="ml-3 text-gray-600 hover:text-gray-900 font-medium">
               Batal
            </a>
        </div>
    </form>
</div>
@endsection
