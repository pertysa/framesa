<form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    <div>
        <label for="judul" class="block text-gray-700 font-semibold mb-2">Judul Berita</label>
        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
               class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-green-500">
    </div>

    <div>
        <label for="isi" class="block text-gray-700 font-semibold mb-2">Isi Berita</label>
        <textarea name="isi" id="isi" rows="6" required
                  class="w-full border-gray-300 rounded-lg p-3 shadow-sm focus:ring-2 focus:ring-green-500">{{ old('isi') }}</textarea>
    </div>

    <div>
        <label for="gambar" class="block text-gray-700 font-semibold mb-2">Upload Gambar</label>
        <input type="file" name="gambar" id="gambar" accept="image/*"
               class="w-full border-gray-300 rounded-lg p-2 shadow-sm focus:ring-2 focus:ring-green-500">
    </div>

    <div class="flex justify-between mt-6">
        <a href="{{ route('admin.berita.index') }}" class="px-5 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
            ⬅️ Kembali
        </a>
        <button type="submit" class="px-6 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">
            💾 Simpan Berita
        </button>
    </div>
</form>
