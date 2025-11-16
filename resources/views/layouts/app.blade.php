<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <!-- Header -->
    <header class="bg-blue-800 text-white p-4 shadow flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 4" class="w-10 h-10 rounded-full">
            <h1 class="text-xl md:text-2xl font-bold">SMKN 4 Bogor</h1>
        </div>

        <!-- Navbar -->
        <nav class="hidden md:flex space-x-6 text-lg font-medium items-center">
            <a href="{{ route('homepage') }}" class="hover:text-yellow-300 transition">Home</a>
            <a href="{{ route('profil-sekolah') }}" class="hover:text-yellow-300 transition">Profil Sekolah</a>
            <a href="#jurusan" class="hover:text-yellow-300 transition">Jurusan</a>
            <a href="#gallery" class="hover:text-yellow-300 transition">Gallery</a>

            {{-- ✅ Cek dulu apakah route kategori.index ada, biar nggak error --}}
            @if (Route::has('kategori.index'))
                <a href="{{ route('kategori.index') }}" class="hover:text-yellow-300 transition">Kategori</a>
            @else
                <a href="#kategori" class="hover:text-yellow-300 transition">Kategori</a>
            @endif

            <a href="#alamat" class="hover:text-yellow-300 transition">Alamat</a>
        </nav>

        <!-- Login / Logout -->
        <div class="hidden md:flex space-x-4 ml-4">
            @guest
                <a href="{{ route('login') }}" class="bg-yellow-400 text-blue-900 px-4 py-2 rounded-lg font-semibold hover:bg-yellow-300 transition">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-900 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">Register</a>
            @else
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                        Logout
                    </button>
                </form>
            @endguest
        </div>

        <!-- Tombol Menu Mobile -->
        <button class="md:hidden focus:outline-none" onclick="toggleMenu()">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
            </svg>
        </button>
    </header>

    <!-- Main Content -->
    <main class="p-6">
        @yield('content')
    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800 });

        function toggleMenu() {
            const nav = document.querySelector('nav');
            nav.classList.toggle('hidden');
        }
    </script>
</body>
</html>
