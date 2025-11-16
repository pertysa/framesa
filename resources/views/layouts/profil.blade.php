<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - {{ $profil['nama'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-blue-900">

<header class="bg-blue-700 text-white shadow-lg sticky top-0 z-50 p-4 text-center">
    <h1 class="text-2xl font-bold">{{ $profil['nama'] }}</h1>
</header>

<section class="py-20 max-w-5xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-blue-700 mb-6">Tentang Sekolah</h2>
    <p class="text-gray-700 mb-4">{{ $profil['deskripsi'] }}</p>

    <h3 class="text-2xl font-semibold text-blue-700 mt-8 mb-2">Kepala Sekolah</h3>
    <p class="text-gray-700 mb-4">{{ $profil['kepala_sekolah'] }}</p>

    <h3 class="text-2xl font-semibold text-blue-700 mt-8 mb-2">Alamat</h3>
    <p class="text-gray-700 mb-4">{{ $profil['alamat'] }}</p>

    <h3 class="text-2xl font-semibold text-blue-700 mt-8 mb-2">Kontak</h3>
    <p class="text-gray-700 mb-2">Email: {{ $profil['kontak']['email'] }}</p>
    <p class="text-gray-700">Telepon: {{ $profil['kontak']['telepon'] }}</p>
</section>

</body>
</html>
