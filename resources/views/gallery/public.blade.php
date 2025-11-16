@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-blue-700">
            Kategori: {{ $kategori->nama }}
        </h1>
        <a href="{{ url('/') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            ← Kembali ke Beranda
        </a>
    </div>

    @if($photos->count() > 0)
        {{-- kalau nama kategori = ekstrakurikuler, pakai 4 kolom --}}
        @php
            $isEkstra = strtolower(trim($kategori->nama)) === 'ekstrakurikuler';
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 {{ $isEkstra ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-8">
            @foreach($photos as $item)
                <div class="bg-white rounded-lg shadow hover:shadow-xl overflow-hidden transition transform hover:-translate-y-1">
                    @if($item->image)
                        <img src="{{ $item->image }}" 
                             class="w-full h-48 object-cover" 
                             alt="{{ $item->title }}">
                    @endif
                    <div class="p-4 flex flex-col">
                        <h2 class="font-semibold text-lg mb-2">{{ $item->title }}</h2>
                        <p class="text-gray-600 text-sm flex-grow">
                            {{ \Illuminate\Support\Str::limit($item->description ?? 'Belum ada deskripsi.', 100) }}
                        </p>

                        @if($isEkstra)
                        <button 
                            onclick="showModal(`{{ $item->title }}`, `{{ addslashes($item->description ?? '') }}`, `{{ asset('storage/' . $item->image) }}`)" 
                            class="mt-3 bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700 self-start">
                            Baca Selengkapnya
                        </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500">Belum ada foto di kategori ini.</p>
    @endif
</div>

{{-- MODAL baca selengkapnya --}}
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6 relative animate-fadeIn">
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        <img id="modalImage" src="" class="rounded-md w-full h-56 object-cover mb-4" alt="">
        <h2 id="modalTitle" class="text-2xl font-semibold mb-2"></h2>
        <p id="modalDescription" class="text-gray-700 leading-relaxed"></p>
    </div>
</div>

{{-- Animasi & Script --}}
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
  animation: fadeIn 0.25s ease-out;
}
</style>

<script>
function showModal(title, desc, img) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDescription').innerText = desc;
    document.getElementById('modalImage').src = img;
    document.getElementById('detailModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('detailModal').classList.add('hidden');
}
</script>
@endsection
