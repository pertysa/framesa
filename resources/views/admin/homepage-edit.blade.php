echo ^<!DOCTYPE html^>^
<html lang="id">^
<head>^
    <meta charset="UTF-8">^
    <meta name="viewport" content="width=device-width, initial-scale=1.0">^
    <title>Edit Homepage</title>^
    @vite('resources/css/app.css')^
</head>^
<body class="bg-gray-900 min-h-screen text-white font-sans flex items-center justify-center">^
    <div class="w-full max-w-2xl bg-gray-800 p-8 rounded-2xl shadow-xl">^
        <h1 class="text-3xl font-bold mb-6 text-center">Edit Homepage</h1>^
        @if(session('success'))^
            <div class="bg-green-500 text-black p-3 mb-4 rounded">{{ session('success') }}</div>^
        @endif^
        <form method="POST" action="/admin/homepage">^
            @csrf^
            <div class="mb-4">^
                <label class="block mb-2 font-semibold">Judul</label>^
                <input type="text" name="title" value="{{ $homepage->title }}" class="w-full p-3 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">^
            </div>^
            <div class="mb-4">^
                <label class="block mb-2 font-semibold">Konten</label>^
                <textarea name="content" rows="6" class="w-full p-3 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">{{ $homepage->content }}</textarea>^
            </div>^
            <div class="mb-4">^
                <label class="block mb-2 font-semibold">URL Gambar</label>^
                <input type="text" name="image" value="{{ $homepage->image }}" class="w-full p-3 rounded bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-purple-500">^
            </div>^
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition duration-300">Update Homepage</button>^
        </form>^
    </div>^
</body>^
</html> > C:\xampp\htdocs\gallery-sekolah-smkn4\resources\views\admin\homepage-edit.blade.php
