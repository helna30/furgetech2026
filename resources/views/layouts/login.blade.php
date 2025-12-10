{{-- resources/views/layouts/login.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk - Furgetech Academy')</title>

    <!-- Google Font Inter (mirip Dicoding) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CDN (paling gampang & pasti jalan) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
        }
    </style>

    @yield('styles')
</head>
<body class="h-full">

<div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-10">
        <!-- Logo + Judul -->
        <div class="text-center">
            <div class="mx-auto w-28 h-28 bg-white rounded-full shadow-2xl flex items-center justify-center mb-8 border-4 border-indigo-600">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="#4338ca" stroke-width="3"/>
                    <path d="M8 12L11 15L16 9" stroke="#4338ca" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="text-5xl font-black text-gray-900">Furgetech Academy</h2>
            <p class="mt-4 text-xl text-gray-600 font-medium">Masuk ke akun Anda</p>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
            <div class="px-10 py-12">
                @yield('content')
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center">
            <p class="text-gray-500 text-sm">
                © 2025 Furgetech Academy • Dibuat dengan ❤️ menggunakan Laravel
            </p>
        </div>
    </div>
</div>

</body>
</html>
