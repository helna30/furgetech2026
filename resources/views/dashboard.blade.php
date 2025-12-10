<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Furgetech Academy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body>
<div class="page">
    <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark" style="background:#206bc4;">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="/admin/dashboard">Furgetech Admin</a>
            <div class="navbar-nav flex-column w-100">
                <a class="nav-link text-white active" href="/admin/dashboard">
                    <i class="ti ti-layout-dashboard me-2"></i> Dashboard
                </a>
                <a class="nav-link text-white" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="ti ti-logout me-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </aside>

    <div class="page-wrapper">
        <div class="container-xl">
            <div class="page-header d-print-none">
                <h1 class="page-title text-white">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h1>
            </div>
            <div class="row row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <h2 class="mb-4">Dashboard Admin Furgetech Academy</h2>
                            <p class="lead">Anda berhasil masuk sebagai Administrator</p>
                            <div class="mt-5">
                                <a href="/" class="btn btn-light btn-lg">Kembali ke Landing Page</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
</body>
</html>
