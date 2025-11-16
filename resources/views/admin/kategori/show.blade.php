@extends('layouts.app')

@section('content')
<section class="py-20 bg-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold mb-12 text-center text-blue-700">{{ $kategori->nama }}</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($kategori->galleries as $item)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <img src="{{ $item->image) }}" alt="{{ $item->title ?? $kategori->nama }}" class="w-full h-64 object-cover">
                <div class="p-4 text-center">
                    <h3 class="text-lg font-semibold text-blue-700">{{ $item->title ?? 'Foto' }}</h3>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ url()->previous() }}" class="bg-yellow-400 text-blue-900 px-6 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition">Kembali</a>
        </div>
    </div>
</section>
@endsection