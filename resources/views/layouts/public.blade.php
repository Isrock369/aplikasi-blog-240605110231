<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog Kami')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            font-size: 14px;
            color: #333;
        }

        /* Navbar */
        .navbar-public {
            background-color: #2C3E50;
            padding: 14px 0;
        }
        .navbar-public .navbar-brand {
            color: #ffffff;
            font-weight: 600;
            font-size: 18px;
            line-height: 1.1;
        }
        .navbar-public .navbar-brand span {
            display: block;
            font-size: 11px;
            font-weight: 400;
            color: #aaaaaa;
        }
        .navbar-public .nav-link {
            color: #cccccc !important;
            font-size: 13px;
            padding: 4px 10px !important;
            transition: color .15s;
        }
        .navbar-public .nav-link:hover {
            color: #ffffff !important;
        }

        /* Layout */
        .main-wrapper {
            max-width: 1000px;
            margin: 0 auto;
            padding: 36px 16px;
        }

        /* Artikel card */
        .artikel-card {
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 28px;
            box-shadow: 0 1px 6px rgba(0,0,0,.06);
        }
        .artikel-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        .artikel-card .card-body {
            padding: 20px 24px 24px;
        }
        .artikel-card .badge-kategori {
            display: inline-block;
            background-color: #e8f5e9;
            color: #2e7d32;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .artikel-card h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1a1a1a;
            line-height: 1.35;
        }
        .artikel-card .meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 12px;
            color: #888;
        }
        .artikel-card .meta .avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #2e7d32;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .artikel-card p {
            font-size: 13px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 16px;
        }
        .btn-baca {
            background-color: #2e7d32;
            color: #ffffff;
            font-size: 12px;
            font-weight: 500;
            padding: 7px 18px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: background .15s;
        }
        .btn-baca:hover {
            background-color: #1b5e20;
            color: #ffffff;
        }

        /* Sidebar */
        .sidebar-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 1px 6px rgba(0,0,0,.06);
            margin-bottom: 20px;
        }
        .sidebar-card h6 {
            font-size: 13px;
            font-weight: 700;
            color: #333;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .kategori-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
            transition: background .15s;
            margin-bottom: 2px;
        }
        .kategori-item:hover {
            background-color: #f4f4f9;
            color: #333;
        }
        .kategori-item.active {
            background-color: #e8f5e9;
            color: #2e7d32;
            font-weight: 600;
        }
        .kategori-item .count {
            background-color: #e9ecef;
            color: #555;
            font-size: 11px;
            font-weight: 600;
            min-width: 22px;
            height: 22px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
        }
        .kategori-item.active .count {
            background-color: #2e7d32;
            color: #fff;
        }

        /* Artikel terkait (sidebar detail) */
        .terkait-item {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
            text-decoration: none;
            color: inherit;
        }
        .terkait-item:hover .terkait-judul {
            color: #2e7d32;
        }
        .terkait-item img {
            width: 60px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            flex-shrink: 0;
        }
        .terkait-judul {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            line-height: 1.4;
            margin-bottom: 3px;
        }
        .terkait-tanggal {
            font-size: 11px;
            color: #999;
        }

        /* Detail artikel */
        .detail-gambar {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .detail-isi {
            font-size: 14px;
            line-height: 1.9;
            color: #444;
        }
        .detail-isi p {
            margin-bottom: 1.2em;
        }

        /* Breadcrumb */
        .breadcrumb-custom {
            font-size: 12px;
            margin-bottom: 16px;
        }
        .breadcrumb-custom a {
            color: #2e7d32;
            text-decoration: none;
        }
        .breadcrumb-custom a:hover {
            text-decoration: underline;
        }
        .breadcrumb-custom span {
            color: #999;
            margin: 0 5px;
        }

        /* Footer */
        .footer-public {
            background-color: #2C3E50;
            color: #aaaaaa;
            text-align: center;
            padding: 18px;
            font-size: 12px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <nav class="navbar-public">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('public.index') }}" class="navbar-brand" style="text-decoration:none;">
                    Blog Kami
                    <span>Artikel terbaru seputar teknologi dan pemrograman</span>
                </a>
                <div class="d-flex gap-2">
                    <a href="{{ route('public.index') }}" class="nav-link">Beranda</a>
                    <a href="{{ route('public.index') }}" class="nav-link">Artikel</a>
                    <a href="{{ route('public.index') }}" class="nav-link">Kategori</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="row g-4">
            <div class="col-lg-8">
                @yield('content')
            </div>
            <div class="col-lg-4">
                @yield('sidebar')
            </div>
        </div>
    </div>

    <div class="footer-public">
        &copy; {{ date('Y') }} Blog Kami. Seluruh hak cipta dilindungi.
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
