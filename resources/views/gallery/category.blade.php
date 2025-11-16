<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kategori->nama }} - Galeri SMKN 4</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body class="bg-white text-gray-800">

    <!-- Header -->
    <header class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">Galeri SMKN 4 Bogor</h1>
            <a href="{{ url('/') }}"
                class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-100 transition">
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-6 py-12">

        <!-- Judul -->
        <h2 class="text-3xl font-bold text-blue-700 text-center mb-10 uppercase tracking-wide" data-aos="fade-up">
            {{ $kategori->nama }}
        </h2>

        <!-- Grid Galeri -->
        @if($photos->isEmpty())
        <p class="text-center text-gray-500">Belum ada foto di kategori ini.</p>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($photos as $photo)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl overflow-hidden transition transform hover:-translate-y-1 duration-300" data-aos="zoom-in">
                <img src="{{ $photo->image }}"
                    alt="{{ $photo->title }}"
                    class="w-full h-56 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-lg text-blue-700 mb-2">{{ $photo->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        {{ \Illuminate\Support\Str::limit($photo->deskripsi ?? 'Tidak ada deskripsi.', 100) }}
                    </p>
                    <button
                        onclick="showModal(`{{ $photo->title }}`, `{{ addslashes($photo->deskripsi ?? '') }}`, `{{$photo->image }}`, `{{ \Carbon\Carbon::parse($photo->created_at)->translatedFormat('d F Y') }}`)"
                        class="bg-blue-600 text-white text-sm px-3 py-2 rounded-lg hover:bg-blue-700 transition">
                        Baca Selengkapnya
                    </button>
                    <p class="text-gray-400 text-xs mt-2">
                        📅 {{ \Carbon\Carbon::parse($photo->created_at)->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </main>

    <!-- Modal Pop-up -->
    <div id="detailModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300">
        <div id="modalBox" class="bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl max-w-lg w-full p-6 relative transform scale-95 opacity-0 transition-all duration-300">
            <button onclick="closeModal()" class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-3xl">&times;</button>
            <img id="modalImage" src="" class="rounded-md w-full h-56 object-cover mb-4" alt="">
            <h2 id="modalTitle" class="text-2xl font-semibold mb-1 text-blue-700"></h2>
            <span id="modalDate" class="text-gray-500 text-sm mb-3 block"></span>
            <p id="modalDescription" class="text-gray-700 leading-relaxed"></p>
        </div>
    </div>

    <!-- Animasi -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <!-- Modal Script -->
    <script>
        const modal = document.getElementById('detailModal');
        const modalBox = document.getElementById('modalBox');

        function showModal(title, desc, img, date) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalDescription').innerText = desc;
            document.getElementById('modalImage').src = img;
            document.getElementById('modalDate').innerText = '📅 ' + date;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalBox.classList.remove('scale-95', 'opacity-0');
                modalBox.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal() {
            modalBox.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }
    </script>

</body>

</html>