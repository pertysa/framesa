@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-700">Galeri</h1>
        <a href="{{ route('admin.gallery.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
           ➕ Tambah Galeri
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border border-gray-200">
        <thead class="bg-blue-100">
            <tr>
                <th class="py-2 px-4 border">ID</th>
                <th class="py-2 px-4 border">Judul</th>
                <th class="py-2 px-4 border">Kategori</th>
                <th class="py-2 px-4 border">Gambar</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $gallery)
            <tr class="hover:bg-gray-50">
                <td class="py-2 px-4 border">{{ $gallery->id }}</td>
                <td class="py-2 px-4 border">{{ $gallery->title }}</td>
                <td class="py-2 px-4 border">{{ $gallery->kategori->nama ?? '-' }}</td>
                <td class="py-2 px-4 border">
                    <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}" class="w-20 h-20 object-cover rounded">
                </td>
                <td class="py-2 px-4 border flex gap-2">
                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="text-blue-500 hover:underline">Edit</a>
                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-gray-500">Belum ada galeri.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
