{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Furgetech Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-10">
            <div class="mx-auto w-24 h-24 bg-white rounded-full shadow-xl flex items-center justify-center">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="#4338ca" stroke-width="3"/>
                    <path d="M8 12L11 15L16 9" stroke="#4338ca" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mt-6">Masuk ke Akun Anda</h1>
            <p class="text-lg text-gray-600 mt-2">Gunakan email admin untuk masuk</p>
        </div>

        <!-- Form Login Cantik -->
        <div class="bg-white rounded-3xl shadow-2xl p-10">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="admin@furgetech.com" required autofocus
                               class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-600 focus:outline-none transition text-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" value="12345678" required
                               class="w-full px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-indigo-600 focus:outline-none transition text-lg">
                    </div>

                    <!-- TOMBOL MASUK — BESAR & CANTIK -->
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-700 text-white font-bold text-2xl py-6 rounded-2xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition duration-300 mt-8">
                        MASUK KE DASHBOARD ADMIN
                    </button>
                </div>
            </form>

            <div class="text-center mt-8">
                <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Belum punya akun? Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>
