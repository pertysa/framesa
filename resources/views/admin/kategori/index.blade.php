@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Kategori</h1>
        <a href="{{ route('admin.kategori.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Tambah</a>
    </div>

    <table class="min-w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2 text-left">Nama</th>
                <th class="border px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoris as $kategori)
                <tr>
                    <td class="border px-4 py-2">{{ $kategori->nama }}</td>
                    <td class="border px-4 py-2 text-center">
                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
