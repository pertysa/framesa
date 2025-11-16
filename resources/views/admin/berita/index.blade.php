<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

    {{-- Header Dashboard --}}
    <div class="bg-blue-600 text-white py-5 px-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold" data-aos="fade-right" data-aos-duration="800">📌 Dashboard</h1>
        <a href="{{ route('admin.dashboard') }}" 
           class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold shadow hover:bg-gray-100 transition-all duration-300"
           data-aos="fade-left" data-aos-duration="800">🏠 Kembali ke Dashboard</a>
    </div>

    {{-- Konten --}}
    <div class="max-w-6xl mx-auto mt-10 bg-white shadow-lg p-8 rounded-2xl" data-aos="fade-up" data-aos-duration="800">
        <a href="{{ route('admin.berita.create') }}" 
           class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 ease-in-out transform hover:scale-105">
           ➕ Tambah Berita
        </a>

        <table class="w-full mt-6 border-collapse" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <thead class="bg-blue-100">
                <tr>
                    <th class="border p-3 text-left">No</th>
                    <th class="border p-3 text-left">Judul</th>
                    <th class="border p-3 text-left">Gambar</th>
                    <th class="border p-3 text-left">Tanggal</th>
                    <th class="border p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($beritas as $index => $berita)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="border p-3">{{ $index + 1 }}</td>
                    <td class="border p-3">{{ $berita->judul }}</td>
                    <td class="border p-3">
                        @if($berita->gambar)
                            <img src="{{ asset('storage/'.$berita->gambar) }}" alt="Gambar" class="h-16 rounded-md">
                        @else
                            <span class="text-gray-400 italic">Tidak ada</span>
                        @endif
                    </td>
                    <td class="border p-3">{{ $berita->tanggal }}</td>
                    <td class="border p-3 flex gap-2">
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-all duration-200">✏️ Edit</a>
                        <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" onsubmit="return confirm('Yakin hapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-md hover:bg-red-600 transition-all duration-200">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>
</html>
