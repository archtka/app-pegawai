<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'App Pegawai')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="centered-layout-wrapper">
        <header class="top-navbar">
            <div class="navbar-container">
                <a href="{{ route('dashboard') }}" class="navbar-brand">App Pegawai</a>

                <nav class="navbar-links" aria-label="Menu utama">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">Pegawai</a>
                    <a href="{{ route('departments.index') }}" class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">Departemen</a>
                    <a href="{{ route('positions.index') }}" class="nav-link {{ request()->routeIs('positions.*') ? 'active' : '' }}">Jabatan</a>
                    <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">Absensi</a>
                    <a href="{{ route('salaries.index') }}" class="nav-link {{ request()->routeIs('salaries.*') ? 'active' : '' }}">Gaji</a>
                </nav>

                @auth
                <div class="navbar-user-area">
                    <span class="navbar-username">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-logout">Keluar</button>
                    </form>
                </div>
                @endauth

                <div class="navbar-user-dropdown" data-dropdown>
                    <button type="button" class="dropdown-toggle" data-dropdown-toggle aria-expanded="false">
                        Menu &#9662;
                    </button>

                    <div class="dropdown-menu" data-dropdown-menu>
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('employees.index') }}">Pegawai</a>
                        <a href="{{ route('departments.index') }}">Departemen</a>
                        <a href="{{ route('positions.index') }}">Jabatan</a>
                        <a href="{{ route('attendances.index') }}">Absensi</a>
                        <a href="{{ route('salaries.index') }}">Gaji</a>
                        @auth
                        <form action="{{ route('logout') }}" method="POST" class="dropdown-logout-form">
                            @csrf
                            <button type="submit" class="dropdown-logout-btn">Keluar ({{ auth()->user()->name }})</button>
                        </form>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            <div class="content-card">
                <h2>@yield('page-title', 'Dashboard')</h2>

                {{-- Flash Notification: Sukses --}}
                @if (session('success'))
                    <div class="alert alert-success" role="status" data-alert>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="alert-close" data-alert-close aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                {{-- Flash Notification: Error --}}
                @if (session('error'))
                    <div class="alert alert-error" role="alert" data-alert>
                        <span>{{ session('error') }}</span>
                        <button type="button" class="alert-close" data-alert-close aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-error" role="alert" data-alert>
                        <div>
                            <strong>Mohon periksa kembali isian formulir:</strong>
                            <ul class="alert-list">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="alert-close" data-alert-close aria-label="Tutup notifikasi">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer>
            <p>&copy; {{ date('Y') }} App Pegawai &mdash; Sistem Manajemen Karyawan Laravel 11.</p>
        </footer>
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
