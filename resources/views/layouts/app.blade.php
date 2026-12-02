<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Event') · SMK TI Dwiguna</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0E1F3F">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>

@auth
    @php $role = auth()->user()->role; @endphp
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMK TI Dwiguna">
                <div>
                    <strong>SMK TI DWIGUNA</strong>
                    <small>Event Sekolah</small>
                </div>
            </a>

            <div class="side-label">Menu</div>
            <nav class="side-nav">
                @if($role === 'admin')
                    <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> Event</a>
                    <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Pendaftaran</a>
                    <a href="{{ route('admin.guests.create') }}" class="{{ request()->routeIs('admin.guests.*') ? 'active' : '' }}"><i class="bi bi-person-plus"></i> Tambah Tamu</a>
                    <a href="{{ route('scan.index') }}" class="{{ request()->routeIs('scan.*') ? 'active' : '' }}"><i class="bi bi-qr-code-scan"></i> Scan Tiket</a>
                @elseif($role === 'petugas')
                    <a href="{{ route('scan.index') }}" class="{{ request()->routeIs('scan.*') ? 'active' : '' }}"><i class="bi bi-qr-code-scan"></i> Scan Tiket</a>
                @else
                    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}"><i class="bi bi-ticket-perforated"></i> Daftar Event</a>
                @endif
            </nav>

            <div class="side-user">
                <div class="name">{{ auth()->user()->name }}</div>
                <span class="role">{{ $role }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </aside>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="content-wrap">
            <header class="topbar d-lg-none">
                <button type="button" id="sidebarToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
                <img src="{{ asset('images/logo.png') }}" alt="">
                <strong>SMK TI DWIGUNA</strong>
            </header>

            <main class="content-main">
                @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        const sb = document.getElementById('sidebar'), ov = document.getElementById('sidebarOverlay');
        const toggle = () => { sb.classList.toggle('open'); ov.classList.toggle('show'); };
        document.getElementById('sidebarToggle').addEventListener('click', toggle);
        ov.addEventListener('click', toggle);
    </script>
@else
    <div class="guest-bg">
        <div class="guest-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SMK TI Dwiguna">
            <h1>SMK TI DWIGUNA</h1>
            <p>Event Sekolah</p>
        </div>
        <div class="container">
            @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif
            @yield('content')
        </div>
    </div>
@endauth

@stack('scripts')
</body>
</html>
