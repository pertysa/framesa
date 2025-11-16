{{-- resources/views/admin/gallery/edit.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Galeri - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    {{-- Header --}}
    <div class="bg-blue-700 text-white text-center py-6 shadow-lg">
        <h1 class="text-3xl font-semibold">🖼️ Edit Foto Galeri</h1>
    </div>

    {{-- Form Container --}}
    <div class="max-w-xl mx-auto bg-white mt-10 p-8 rounded-2xl shadow-xl border border-gray-200">
        <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Judul Foto --}}
            <div>
                <label for="title" class="block text-gray-700 font-medium mb-2">Judul Foto</label>
                <input type="text" name="title" id="title" 
                       value="{{ old('title', $gallery->title) }}" required
                       class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            {{-- Deskripsi Foto --}}
            <div>
                <label for="deskripsi" class="block text-gray-700 font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Tambahkan deskripsi foto...">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
            </div>

            {{-- Pilih Kategori --}}
            <div>
                <label for="kategori_id" class="block text-gray-700 font-medium mb-2">Kategori</label>
                <select name="kategori_id" id="kategori_id" 
                        class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <option value="" disabled>Pilih Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ $gallery->kategori_id == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Preview Foto Lama --}}
            <div>
                <label class="block text-gray-700 font-medium mb-2">Foto Saat Ini</label>
                <img src="{{ $gallery->image }}" 
                     alt="Foto Lama" 
                     class="w-full rounded-xl shadow-md border border-gray-200">
            </div>

            {{-- Upload Foto Baru --}}
            <div>
                <label for="image" class="block text-gray-700 font-medium mb-2">Ganti Foto (opsional)</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full border-gray-300 rounded-lg p-2 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti foto.</p>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-between mt-8">
                <a href="{{ route('admin.gallery.index') }}" 
                   class="px-5 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition">
                    ⬅️ Kembali
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Footer --}}
    <footer class="text-center text-gray-500 text-sm mt-10 mb-6">
        &copy; {{ date('Y') }} SMKN 4 Bogor - Admin Panel
    </footer>

</body>
</html>
