<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKN 4 Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center bg-gray-100">

    <!-- Background -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/lapangan.jpeg') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center">
        <!-- Logo -->
        <img src="{{ asset('images/logoframesa.jpeg') }}" alt="Logoframesa.jpeg" class="w-20 h-20 mb-4 rounded-full shadow-md">

        <h2 class="text-3xl font-bold text-blue-700 text-center mb-6">Login Admin</h2>

        <form method="POST" action="{{ route('login') }}" class="w-full space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" required autofocus
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center space-x-2 text-gray-700">
                    <input type="checkbox" name="remember" class="form-checkbox h-4 w-4">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline text-sm">Forgot password?</a>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-blue-700 text-white font-semibold py-2 rounded-lg hover:bg-blue-800 transition">
                Login
            </button>
        </form>

        <p class="text-center text-gray-600 mt-4">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-blue-700 hover:underline">Register</a>
        </p>
    </div>

</body>
</html>
