<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CampusCare | Sistem Pelaporan Fasilitas Kampus')</title>
    <meta name="description" content="@yield('meta_description', 'CampusCare adalah platform pelaporan kerusakan fasilitas kampus yang cepat, transparan, dan terstruktur.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title', 'CampusCare | Sistem Pelaporan Fasilitas Kampus')">
    <meta property="og:description" content="@yield('meta_description', 'CampusCare adalah platform pelaporan kerusakan fasilitas kampus yang cepat, transparan, dan terstruktur.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="CampusCare">
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f4f6f9; color: #222; min-height: 100vh; display: flex; flex-direction: column; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        header { background: #1d4ed8; }
        nav { padding: 14px 32px; display: flex; gap: 20px; align-items: center; flex-wrap: wrap; max-width: 1120px; margin: 0 auto; }
        nav strong { color: #fff; font-size: 18px; margin-right: 12px; }
        nav a { color: #dbeafe; text-decoration: none; font-size: 14px; font-weight: 500; }
        nav a:hover, nav a.active { color: #fff; text-decoration: underline; }
        main { max-width: 1120px; width: 100%; margin: 32px auto; padding: 0 16px; flex: 1; box-sizing: border-box; }
        footer.site-footer { background: #fff; border-top: 1px solid #e5e7eb; padding: 18px 16px; margin-top: 40px; text-align: center; color: #4b5563; font-size: 13px; }
        .detail-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .detail-meta-item { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 8px; padding: 10px 12px; }
        .detail-meta-item small { display: block; color: #6b7280; font-size: 12px; margin-bottom: 4px; }
        .detail-image { display: block; width: 100%; max-width: 640px; height: auto; max-height: 400px; object-fit: cover; border-radius: 10px; border: 1px solid #e5e7eb; margin: 16px 0; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .alert { background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 500; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error ul { margin: 6px 0 0 18px; padding: 0; }
        .field-error { color: #dc2626; font-size: 12px; margin-top: 4px; font-weight: 500; }
        .file-hint { display: block; color: #6b7280; font-size: 12px; margin-top: 4px; }
        .preview-img { display: block; max-width: 220px; max-height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid #d1d5db; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        th, td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        th { background: #eff6ff; font-weight: 600; }
        .badge { padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #e5e7eb; display: inline-block; }
        .badge.Menunggu, .badge.Diajukan { background: #fef3c7; color: #92400e; }
        .badge.Diverifikasi { background: #dbeafe; color: #1e40af; }
        .badge.Diproses { background: #ede9fe; color: #5b21b6; }
        .badge.Selesai { background: #d1fae5; color: #065f46; }
        .empty { text-align: center; color: #6b7280; padding: 24px; }
        .thumb { width: 42px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #1d4ed8; color: #fff; }
        .btn-primary:hover { background: #1e40af; }
        .btn-secondary { background: #e5e7eb; color: #374151; }
        .btn-secondary:hover { background: #d1d5db; }
        .btn-edit { background: #dbeafe; color: #1e40af; padding: 5px 10px; }
        .btn-delete { background: #fee2e2; color: #b91c1c; padding: 5px 10px; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .card { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.1); max-width: 600px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; box-sizing: border-box; font-family: inherit; }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <nav aria-label="Navigasi utama">
            <strong>CampusCare (Laravel DB)</strong>
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Laporan</a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a>
            <a href="{{ route('locations.index') }}" class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">Lokasi</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Users</a>
            <a href="{{ route('report-histories.index') }}" class="{{ request()->routeIs('report-histories.*') ? 'active' : '' }}">Riwayat Status</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error">
                <strong>Validasi gagal:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <p>&copy; {{ date('Y') }} CampusCare · Sistem Pelaporan Fasilitas Kampus</p>
    </footer>
</body>
</html>
