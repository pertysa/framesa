@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-8">
    <h1 class="text-3xl font-bold text-center mb-6 text-blue-700">Daftar Jurusan</h1>

    {{-- Tombol tambah --}}
    <div class="text-right mb-4">
        <a href="{{ route('admin.jurusan.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah Jurusan
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-800 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
    @endif

    {{-- Tabel data jurusan --}}
    <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-sm">
        <thead class="bg-gray-100">
            <tr class="text-center font-semibold text-gray-700">
                <th class="p-3 border-b">No</th>
                <th class="p-3 border-b">Nama</th>
                <th class="p-3 border-b">Deskripsi</th>
                <th class="p-3 border-b">Foto</th>
                <th class="p-3 border-b">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jurusans as $index => $jurusan)
            <tr class="text-center hover:bg-gray-50 transition">
                <td class="p-3 border-b">{{ $jurusans->firstItem() + $index }}</td>
                <td class="p-3 border-b font-semibold">{{ $jurusan->nama }}</td>
                <td class="p-3 border-b text-gray-600">{{ $jurusan->deskripsi ?? '-' }}</td>
                <td class="p-3 border-b">
                    @if($jurusan->foto)
                    <img
                        src="{{     str_replace(' ', '%20', $jurusan->foto) }}"
                        alt="{{ $jurusan->nama }}"
                        class="h-16 w-16 object-cover rounded-lg mx-auto shadow-sm">
                    @else
                    <div class="text-gray-400 italic">No Image</div>
                    @endif
                </td>
                <td class="p-3 border-b">
                    <a href="{{ route('admin.jurusan.edit', $jurusan->id) }}"
                        class="text-blue-600 hover:underline">Edit</a>
                    |
                    <form action="{{ route('admin.jurusan.destroy', $jurusan->id) }}"
                        method="POST" class="inline-block"
                        onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data jurusan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $jurusans->links() }}
    </div>
</div>
@endsection