<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SPMS') - Sistem Manajemen Proyek</title>
    <link rel="stylesheet" href="{{ asset('css/spms.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <h1>SPMS</h1>
                <span>Sistem Manajemen Proyek Perangkat Lunak</span>
            </div>

            <nav>
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Proyek</a>
                <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}">Tugas</a>
                @if(auth()->user()->isAdmin() || auth()->user()->isProjectManager())
                    <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Klien</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Pengguna</a>
                @endif
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-16">
                @csrf
                <button class="btn-text" type="submit">Logout</button>
            </form>
        </aside>

        <main class="main">
            <div class="topbar">
                <div class="page-title">
                    <h2>@yield('page_title', 'Dashboard')</h2>
                    <p>@yield('page_subtitle', 'Pemantauan proyek, tugas, tim, dan klien.')</p>
                </div>
                <div class="user-pill">
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->roleLabel() }}</span>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
