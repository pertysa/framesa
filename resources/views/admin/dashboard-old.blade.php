<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMKN 4 Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #e0f2fe, #ffffff);
            color: #1e3a8a;
            overflow-x: hidden;
        }
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(59, 130, 246, 0.4);
        }
        .card-hover {
            transition: all 0.3s ease-in-out;
        }
        .card-hover:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 0 25px rgba(59, 130, 246, 0.3);
        }
        .sidebar-item {
            transition: all 0.25s ease;
        }
        .sidebar-item:hover {
            background-color: rgba(59, 130, 246, 0.3);
            transform: translateX(4px);
        }
        .sidebar-active {
            background-color: rgba(37, 99, 235, 0.5);
        }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-700 text-white flex flex-col justify-between p-4">
        <div>
            <div class="text-2xl font-bold flex items-center space-x-2 px-2 mb-8">
                <i class='bx bxs-cog text-3xl animate-spin-slow'></i>
                <span>Admin Panel</span>
            </div>

            <nav class="flex flex-col space-y-2">
                @php
                    $menuItems = [
                        ['route' => 'admin.dashboard', 'icon' => 'bxs-dashboard', 'label' => 'Dashboard'],
                        ['route' => 'admin.jurusan.index', 'icon' => 'bxs-book-content', 'label' => 'Jurusan'],
                        ['route' => 'admin.gallery.index', 'icon' => 'bxs-photo-album', 'label' => 'Galeri'],
                        ['route' => 'admin.kategori.index', 'icon' => 'bxs-category', 'label' => 'Kategori'],
                        ['route' => 'admin.admins.index', 'icon' => 'bxs-user-detail', 'label' => 'Admin'],
                    ];
                @endphp

                @foreach($menuItems as $item)
                    <a href="{{ route($item['route']) }}" 
                       class="flex items-center space-x-3 py-2.5 px-3 rounded-lg sidebar-item 
                       {{ request()->routeIs($item['route']) ? 'sidebar-active' : '' }}">
                        <i class='bx {{ $item['icon'] }} text-lg text-white'></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-10">
            @csrf
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-800 py-2.5 rounded-lg flex items-center justify-center space-x-2 font-semibold transition">
                <i class='bx bx-log-out'></i>
                <span>Logout</span>
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 relative">
        <!-- Navbar -->
        <div class="glass fixed top-0 left-64 right-0 flex justify-between items-center px-8 py-4 shadow-lg z-10">
            <div class="flex items-center space-x-3">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="w-10 h-10 rounded-full border-2 border-blue-600" alt="Admin">
                <h2 class="text-lg font-semibold text-blue-700">Admin SMKN 4 Bogor</h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-green-700 font-medium bg-green-200/50 px-3 py-1 rounded-full">Online</span>
                <a href="{{ url('/') }}" target="_blank"
                   class="bg-gradient-to-r from-blue-400 to-blue-600 px-4 py-2 rounded-lg font-medium hover:scale-105 transition">
                    <i class='bx bx-world'></i> Homepage
                </a>
            </div>
        </div>

        <div class="mt-24"></div>

        <!-- Welcome -->
        <div class="glass p-8 rounded-2xl shadow-lg mb-10" data-aos="fade-up">
            <h1 class="text-3xl font-bold text-blue-700 mb-3">Selamat Datang, Admin 👋</h1>
            <p class="text-blue-900 text-lg">Gunakan panel ini untuk mengelola seluruh data sekolah: jurusan, galeri, kategori, dan admin.</p>
        </div>

        <!-- Statistik -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            @php
                $stats = [
                    ['icon' => 'bxs-book', 'title' => 'Jurusan', 'value' => $jurusanCount ?? 0],
                    ['icon' => 'bxs-category', 'title' => 'Kategori', 'value' => $kategoriCount ?? 0],
                    ['icon' => 'bxs-image', 'title' => 'Galeri', 'value' => $galleryCount ?? 0],
                    ['icon' => 'bxs-user', 'title' => 'Admin', 'value' => $adminCount ?? 0],
                ];
            @endphp
            @foreach($stats as $s)
                <div class="glass p-6 rounded-2xl card-hover flex items-center space-x-4" data-aos="zoom-in">
                    <div class="bg-blue-100 p-4 rounded-full text-blue-700">
                        <i class='bx {{ $s['icon'] }} text-2xl'></i>
                    </div>
                    <div>
                        <h3 class="text-sm text-blue-700">{{ $s['title'] }}</h3>
                        <p class="text-2xl font-bold text-blue-900">{{ $s['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Menu Cards -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $cards = [
                    ['route' => 'admin.jurusan.index', 'icon' => 'bxs-book-content', 'title' => 'Jurusan', 'desc' => 'Kelola data jurusan'],
                    ['route' => 'admin.kategori.index', 'icon' => 'bxs-category', 'title' => 'Kategori', 'desc' => 'Atur kategori galeri'],
                    ['route' => 'admin.gallery.index', 'icon' => 'bxs-photo-album', 'title' => 'Galeri', 'desc' => 'Kelola foto galeri sekolah'],
                    ['route' => 'admin.admins.index', 'icon' => 'bxs-user-detail', 'title' => 'Admin', 'desc' => 'Kelola akun admin'],
                ];
            @endphp

            @foreach($cards as $card)
                <a href="{{ route($card['route']) }}" 
                   class="glass card-hover p-6 rounded-2xl flex flex-col items-start transition" data-aos="fade-up">
                    <div class="bg-blue-100 text-blue-700 p-4 rounded-full mb-4">
                        <i class='bx {{ $card['icon'] }} text-2xl'></i>
                    </div>
                    <h2 class="text-xl font-semibold mb-1 text-blue-700">{{ $card['title'] }}</h2>
                    <p class="text-blue-900">{{ $card['desc'] }}</p>
                </a>
            @endforeach
        </div>

        <!-- Daftar Admin -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">Daftar Admin</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(\App\Models\User::where('role','admin')->get() as $admin)
                    <div class="glass p-4 rounded-2xl flex flex-col items-center card-hover" data-aos="fade-up">
                        <img src="{{ $admin->foto ?? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' }}" 
                             alt="{{ $admin->name }}" 
                             class="w-20 h-20 rounded-full border-2 border-blue-600 mb-2 object-cover">
                        <h3 class="text-lg font-semibold text-blue-700">{{ $admin->name }}</h3>
                        <p class="text-sm text-blue-900">{{ $admin->email }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    </main>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800 });
    </script>
</body>
</html>
