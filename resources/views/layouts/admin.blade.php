<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - EnglishLearn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fdf8f6;
            color: #1f2937;
            font-size: 0.9rem;
        }

        .admin-navbar {
            background: linear-gradient(90deg, #3b7bbf, #5b96d3);
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background: #ffffff;
            border-right: 1px solid #ece7e4;
        }

        .sidebar .nav-link {
            color: #4b5563;
            border-radius: 8px;
            font-weight: 500;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 4px;
        }

        .sidebar .nav-link:hover {
            background-color: #e8f1fb;
            color: #3b7bbf;
        }

        .sidebar .nav-link.active {
            background-color: #3b7bbf;
            color: #ffffff;
            font-weight: 600;
        }

        .card {
            border-color: #ece7e4;
            border-radius: 12px;
        }

        .btn-primary {
            background-color: #3b7bbf;
            border-color: #3b7bbf;
        }

        .btn-primary:hover {
            background-color: #2f66a0;
            border-color: #2f66a0;
        }
    </style>
</head>

<body>
@php $u = auth()->user(); @endphp

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar px-3" style="min-height: 56px;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-6" href="{{ route('admin.dashboard') }}">
            <span class="bg-white text-primary rounded-2 d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">
                <i class="bi bi-book-half"></i>
            </span>
            EnglishLearn <span class="badge bg-light text-primary ms-1">Admin / Guru</span>
        </a>

        <div class="dropdown ms-auto">
            <button class="btn btn-sm text-white dropdown-toggle d-flex align-items-center gap-2 border-0" type="button" data-bs-toggle="dropdown">
                @if ($u->foto_profil)
                    <img src="{{ asset('storage/' . $u->foto_profil) }}" class="rounded-circle object-fit-cover" width="28" height="28" alt="">
                @else
                    <span class="rounded-circle bg-white text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:12px;">
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    </span>
                @endif
                <span>{{ $u->name }}</span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small">{{ $u->name }}</div>
                    <div class="text-muted" style="font-size: 11px;">{{ $u->email }}</div>
                </li>

                <li>
                    <a class="dropdown-item small mt-1" href="{{ route('profile.show') }}">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 p-3 sidebar">
            <div class="text-uppercase text-muted fw-bold mb-2 px-2" style="font-size: 11px;">
                Menu Utama
            </div>

            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid"></i> Dashboard
                </a>

                <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                    <i class="bi bi-tags"></i> Kategori Materi
                </a>

                <a class="nav-link {{ request()->routeIs('admin.materi.*') ? 'active' : '' }}" href="{{ route('admin.materi.index') }}">
                    <i class="bi bi-journal-text"></i> Kelola Materi
                </a>

                <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ route('admin.siswa.index') }}">
                    <i class="bi bi-people"></i> Data Siswa
                </a>

                <a class="nav-link {{ request()->routeIs('admin.quiz.*') ? 'active' : '' }}" href="{{ route('admin.quiz.index') }}">
                    <i class="bi bi-patch-question"></i> Kelola Quiz
                </a>

                <a class="nav-link {{ request()->routeIs('admin.rekap.*') ? 'active' : '' }}" href="{{ route('admin.rekap.index') }}">
                    <i class="bi bi-bar-chart-line"></i> Rekap Nilai
                </a>
            </nav>
        </aside>

        <main class="col-md-9 col-lg-10 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
