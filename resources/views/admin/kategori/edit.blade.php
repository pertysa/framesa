@extends('layouts.app') 
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Edit Kategori</h2>
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block font-semibold mb-2">Nama Kategori</label>
            <input type="text" name="nama" value="{{ $kategori->nama }}" class="border p-2 w-full rounded" required>
        </div>
        <button class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
