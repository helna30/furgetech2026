{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Furgetech Academy')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind dari CDN (paling gampang & pasti jalan) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Inter (mirip Dicoding) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
    </style>

    @yield('styles')
</head>
<body class="h-full bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <div class="min-h-full">
        @yield('content')
    </div>
</body>
</html>
