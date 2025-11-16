<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kategori->nama }} - Galeri SMKN 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white min-h-screen">
    <div class="container mx-auto py-12 px-6">

        <!-- 🔹 Judul -->
        <h1 class="text-4xl font-bold mb-10 text-center uppercase tracking-widest text-blue-400">
            {{ $kategori->nama }}
        </h1>

        <!-- 🔹 Navigasi antar kategori -->
        <div class="flex justify-center gap-3 mb-10 flex-wrap">
            @foreach($allCategories as $cat)
            <a href="{{ url('/galeri/kategori/' . $cat->id) }}"
                class="px-4 py-2 rounded-full text-sm font-semibold transition
                          {{ $cat->id == $kategori->id 
                              ? 'bg-blue-500 text-white' 
                              : 'bg-gray-700 text-gray-300 hover:bg-gray-600' }}">
                {{ $cat->nama }}
            </a>
            @endforeach
        </div>

        <!-- 🔹 Foto-foto di kategori ini -->
        @if($photos->isEmpty())
        <p class="text-center text-gray-400">Belum ada foto di kategori ini.</p>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($photos as $photo)
            <div class="bg-gray-800 rounded-2xl shadow-lg overflow-hidden hover:scale-105 transition transform duration-300">
                <img src="{{ $photo->image }}"
                    alt="{{ $photo->title }}"
                    class="w-full h-56 object-cover">
                <div class="p-4 flex flex-col">
                    <h2 class="text-lg font-semibold text-blue-300 mb-2">{{ $photo->title }}</h2>
                    <p class="text-gray-400 text-sm flex-grow">
                        {{ \Illuminate\Support\Str::limit($photo->deskripsi ?? 'Tidak ada deskripsi.', 100) }}
                    </p>
                    <button
                        onclick="showModal(
        '{{ addslashes($photo->title) }}', 
        '{{ addslashes($photo->deskripsi ?? 'Tidak ada deskripsi.') }}', 
        '{{ addslashes($photo->image) }}'
    )"
                        class="mt-3 bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700 self-start transition">
                        📖 Baca Selengkapnya
                    </button>

                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- 🔹 MODAL DETAIL -->
    <div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-xl shadow-2xl max-w-lg w-full p-6 relative animate-fadeIn">
            <button onclick="closeModal()" class="absolute top-3 right-4 text-gray-300 hover:text-white text-3xl font-bold">&times;</button>
            <img id="modalImage" src="" class="rounded-md w-full h-56 object-cover mb-4" alt="">
            <h2 id="modalTitle" class="text-2xl font-semibold text-blue-400 mb-3"></h2>
            <p id="modalDescription" class="text-gray-300 leading-relaxed"></p>
        </div>
    </div>

    <!-- 🔹 Animasi & Script Modal -->
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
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
</body>

</html>