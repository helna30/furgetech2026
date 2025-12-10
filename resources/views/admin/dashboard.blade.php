<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Furgetech Academy</title>

    <!-- Tabler.io CSS dari CDN (versi terbaru 2025) -->
    <link rel="stylesheet" href="https://cdn quotidian.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
</head>
<body class="layout-fluid">

<div class="page">
    <!-- Sidebar -->
    <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark" style="background: #206bc4;">
        <div class="container-fluid">
            <a class="navbar-brand navbar-brand-autodark" href="/admin/dashboard">
                <strong>Furgetech Admin</strong>
            </a>
            <div class="navbar-nav flex-column">
                <a class="nav-link text-white active" href="/admin/dashboard">
                    <i class="ti ti-layout-dashboard me-2"></i> Dashboard
                </a>
                <a class="nav-link text-white" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="ti ti-logout me-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </aside>

    <!-- Content -->
    <div class="page-wrapper">
        <div class="container-xl">
            <div class="page-header d-print-none">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="page-title">Dashboard Furgetech Academy</h2>
                        <div class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}!</div>
                    </div>
                </div>
            </div>

            <div class="row row-cards">
                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="bg-primary text-white avatar me-3">U</span>
                                <div>
                                    <div class="h1 mb-0">{{ \App\Models\User::count() }}</div>
                                    <div class="text-muted">Total Pengguna</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="bg-success text-white avatar me-3">P</span>
                                <div>
                                    <div class="h1 mb-0">3</div>
                                    <div class="text-muted">Learning Path</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="bg-warning text-white avatar me-3">T</span>
                                <div>
                                    <div class="h1 mb-0">1</div>
                                    <div class="text-muted">Program Aktif</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <span class="bg-info text-white avatar me-3">S</span>
                                <div>
                                    <div class="h1 mb-0">192.000+</div>
                                    <div class="text-muted">Total Siswa</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabler JS dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
</body>
</html>
