<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Framesa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-cover bg-center flex items-center justify-center" 
      style="background-image: url('{{ asset('images/lapangan.jpeg') }}')">

    <div class="bg-black/60 p-8 rounded-xl w-full max-w-md text-white shadow-lg">
        <!-- Logo Framesa -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logoframesa.jpeg') }}" 
                 alt="Logo Framesa" 
                 class="w-24 h-24 object-contain">
        </div>

        <h1 class="text-center text-2xl font-semibold mb-6">Daftar Akun Baru</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium">Nama</label>
                <input id="name" name="name" type="text" 
                       class="w-full mt-1 px-3 py-2 bg-transparent border border-gray-300 rounded-md text-white placeholder-gray-300 focus:ring focus:ring-indigo-400"
                       placeholder="Masukkan nama" required autofocus autocomplete="name">
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-pink-200" />
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email"
                       class="w-full mt-1 px-3 py-2 bg-transparent border border-gray-300 rounded-md text-white placeholder-gray-300 focus:ring focus:ring-indigo-400"
                       placeholder="Masukkan email" required autocomplete="username">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-200" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password"
                       class="w-full mt-1 px-3 py-2 bg-transparent border border-gray-300 rounded-md text-white placeholder-gray-300 focus:ring focus:ring-indigo-400"
                       placeholder="Masukkan password" required autocomplete="new-password">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-200" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="w-full mt-1 px-3 py-2 bg-transparent border border-gray-300 rounded-md text-white placeholder-gray-300 focus:ring focus:ring-indigo-400"
                       placeholder="Ulangi password" required autocomplete="new-password">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-pink-200" />
            </div>

            <!-- Tombol -->
            <div class="flex items-center justify-between mt-6">
                <a href="{{ route('login') }}" class="text-sm underline text-gray-200 hover:text-white">
                    Sudah punya akun?
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2 rounded-lg">
                    Daftar
                </button>
            </div>
        </form>
    </div>

</body>
</html>
