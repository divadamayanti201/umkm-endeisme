
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Endeisme</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --red: #b42332;
            --red-dark: #941b28;
            --red-light: #fff0f1;
            --black: #202020;
            --text: #292929;
            --muted: #858585;
            --bg: #f7f7f8;
            --white: #ffffff;
            --border: #eeeeef;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        button, a {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            background: var(--black);
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 3px 8px 25px;
            border-bottom: 1px solid #393939;
        }

        .brand img {
            width: 47px;
            height: 47px;
            object-fit: contain;
            background: white;
            padding: 4px;
            border-radius: 10px;
        }

        .brand h2 {
            font-size: 17px;
            letter-spacing: 1.2px;
            font-weight: 800;
        }

        .brand p {
            color: #a5a5a5;
            font-size: 11px;
            margin-top: 4px;
        }

        .menu-label {
            color: #777;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 29px 11px 12px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 13px;
            color: #bcbcbc;
            font-size: 13px;
            font-weight: 500;
            border-radius: 8px;
            transition: .2s;
        }

        .nav-menu a:hover {
            background: #303030;
            color: white;
        }

        .nav-menu a.active {
            background: var(--red);
            color: white;
            box-shadow: 0 5px 14px rgba(180,35,50,.22);
        }

        .nav-icon {
            width: 21px;
            height: 21px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-icon svg {
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #393939;
            padding-top: 17px;
        }

        .logout-button {
            width: 100%;
            background: transparent;
            border: none;
            color: #ffb4ba;
            text-align: left;
            padding: 12px 13px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: .2s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logout-button:hover {
            background: #352326;
        }

        /* OVERLAY */
        .sidebar-overlay {
            display: none;
        }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px 36px;
        }

        /* HEADER */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .page-heading p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px;
        }

        .mobile-menu {
            display: none;
            border: 1px solid var(--border);
            background: white;
            width: 42px;
            height: 42px;
            border-radius: 9px;
            cursor: pointer;
        }

        .mobile-menu svg {
            width: 20px;
            height: 20px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: var(--red-light);
            color: var(--red);
            border-radius: 10px;
            font-size: 17px;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* WELCOME */
        .welcome {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 29px 32px;
            color: white;
            background: linear-gradient(110deg, #991e2b, #c53a47);
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 9px 25px rgba(180,35,50,.12);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 40px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: 7%;
            top: -125px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-tag {
            display: inline-block;
            background: rgba(255,255,255,.15);
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 10px;
            letter-spacing: .5px;
            margin-bottom: 13px;
        }

        .welcome h2 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #ffe5e7;
            font-size: 12px;
            line-height: 1.8;
            max-width: 520px;
        }

        .welcome-date {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.2);
            padding: 13px 17px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .welcome-date span {
            display: block;
            font-size: 10px;
            color: #ffdddd;
            margin-bottom: 5px;
        }

        .welcome-date strong {
            font-size: 13px;
        }

        /* SECTION */
        .section {
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 16px;
        }

        .section-header h3 {
            font-size: 16px;
            font-weight: 800;
        }

        .section-header p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .section-note {
            color: var(--muted);
            font-size: 10px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0,1fr));
            gap: 17px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,.045);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 17px;
        }

        .stat-label {
            color: #777;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 1.8;
        }

        .icon-red {
            background: #fff0f1;
            color: #b42332;
        }

        .icon-orange {
            background: #fff5e9;
            color: #dc8b29;
        }

        .icon-green {
            background: #eaf7ef;
            color: #31965c;
        }

        .icon-black {
            background: #eeeeee;
            color: #333;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 5px;
        }

        .stat-description {
            color: #999;
            font-size: 10px;
        }

        /* QUICK ACCESS */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 17px;
        }

        .quick-card {
            display: block;
            padding: 22px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            transition: .2s;
        }

        .quick-card:hover {
            border-color: #e5a5aa;
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0,0,0,.04);
        }

        .quick-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: var(--red-light);
            color: var(--red);
            border-radius: 11px;
            margin-bottom: 16px;
        }

        .quick-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 1.8;
        }

        .quick-card h4 {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .quick-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            min-height: 38px;
        }

        .quick-link {
            display: inline-block;
            color: var(--red);
            font-size: 11px;
            font-weight: 700;
            margin-top: 14px;
        }

        /* ACTIVITY */
        .activity-live {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #777;
            font-size: 10px;
            background: white;
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 20px;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            background: #35a66b;
            border-radius: 50%;
        }

        .activity-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 5px 22px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: grid;
            place-items: center;
            border-radius: 11px;
        }

        .activity-icon svg {
            width: 19px;
            height: 19px;
            stroke-width: 1.8;
        }

        .activity-red {
            background: #fff0f1;
            color: #b42332;
        }

        .activity-orange {
            background: #fff5e9;
            color: #d68a29;
        }

        .activity-green {
            background: #eaf7ef;
            color: #31965c;
        }

        .activity-content {
            flex: 1;
            min-width: 0;
        }

        .activity-content h4 {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .activity-content p {
            font-size: 11px;
            color: #858585;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .activity-time {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #aaa;
            font-size: 10px;
            margin-top: 7px;
        }

        .activity-time svg {
            width: 12px;
            height: 12px;
        }

        .activity-arrow {
            color: #bbb;
        }

        .activity-arrow svg {
            width: 17px;
            height: 17px;
        }

        .activity-empty {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 15px;
            background: #f5f5f5;
            color: #999;
        }

        .empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .activity-empty h4 {
            font-size: 13px;
            margin-bottom: 7px;
        }

        .activity-empty p {
            max-width: 350px;
            margin: auto;
            color: #999;
            font-size: 11px;
            line-height: 1.7;
        }

        /* FOOTER */
        .footer {
            border-top: 1px solid #e9e9e9;
            padding-top: 18px;
            margin-top: 38px;
            color: #999;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        /* TABLET */
        @media(max-width: 1100px) {
            .main {
                padding: 27px 24px;
            }

            .stats {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .quick-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        /* MOBILE */
        @media(max-width: 700px) {
            .sidebar {
                transform: translateX(-100%);
                width: 270px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 90;
            }

            .main {
                margin-left: 0;
                padding: 20px 16px;
            }

            .topbar {
                align-items: flex-start;
                margin-bottom: 22px;
            }

            .mobile-menu {
                display: grid;
                place-items: center;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .page-heading p {
                font-size: 10px;
            }

            .profile {
                padding: 7px;
            }

            .profile-info {
                display: none;
            }

            .profile-avatar {
                width: 36px;
                height: 36px;
            }

            .welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 23px 21px;
                gap: 19px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .welcome p {
                font-size: 11px;
            }

            .welcome-date {
                padding: 10px 13px;
            }

            .stats {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .quick-card {
                padding: 19px;
            }

            .quick-card p {
                min-height: auto;
            }

            .section-header {
                align-items: flex-start;
            }

            .activity-live,
            .section-note {
                display: none;
            }

            .activity-card {
                padding: 5px 15px;
            }

            .activity-item {
                gap: 11px;
            }

            .activity-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
            }

            .activity-content p {
                font-size: 10px;
            }

            .activity-arrow {
                display: none;
            }

            .footer {
                flex-direction: column;
                line-height: 1.6;
            }
        }

        /* HP KECIL */
        @media(max-width: 420px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .stat-card {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .stat-top {
                flex-direction: row-reverse;
                margin: 0;
            }

            .stat-number {
                font-size: 23px;
                margin: 0 0 0 auto;
                padding-left: 10px;
            }

            .stat-description {
                display: none;
            }

            .stat-label {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-endeisme.jfif') }}" alt="Logo Endeisme">

            <div>
                <h2>ENDEISME</h2>
                <p>Management System</p>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="nav-menu">

            
<a href="{{ route('admin.dashboard') }}"
   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

    <span class="nav-icon">
        <i data-lucide="layout-dashboard"></i>
    </span>
    <span>Dashboard</span>
</a>

<a href="{{ route('admin.produk.index') }}"
   class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">

    <span class="nav-icon">
        <i data-lucide="package"></i>
    </span>
    <span>Data Produk</span>
</a>


           <a href="{{ route('admin.kategori.index') }}"
   class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">

    <span class="nav-icon">
        <i data-lucide="package"></i>
    </span>
    <span>Kategori</span>
</a>

  <a href="{{ route('admin.stok.index') }}"
   class="{{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">

    <span class="nav-icon">
        <i data-lucide="package"></i>
    </span>
    <span>Stok Barang</span>
</a>
           

            <a href="#">
                <span class="nav-icon"><i data-lucide="receipt-text"></i></span>
                <span>Data Transaksi</span>
            </a>

            <a href="#">
                <span class="nav-icon"><i data-lucide="shopping-bag"></i></span>
                <span>Pesanan Online</span>
            </a>

            <a href="#">
                <span class="nav-icon"><i data-lucide="chart-no-axes-combined"></i></span>
                <span>Laporan</span>
            </a>

            <a href="#">
                <span class="nav-icon"><i data-lucide="users"></i></span>
                <span>Kelola Pengguna</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i data-lucide="log-out"></i>
                    Keluar dari Sistem
                </button>
            </form>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- HEADER -->
        <header class="topbar">

            <div class="page-heading">

                <button class="mobile-menu" id="menuButton" aria-label="Buka menu">
                    <i data-lucide="menu"></i>
                </button>

                <div>
                    <h1>Dashboard</h1>
                    <p>Ringkasan aktivitas dan pengelolaan Endeisme.</p>
                </div>

            </div>

            <div class="profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->nama ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>

            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <div class="welcome-content">

                <span class="welcome-tag">ADMINISTRATOR PANEL</span>

                <h2>
                    Selamat datang,
                    {{ auth()->user()->nama ?? 'Admin' }}!
                </h2>

                <p>
                    Kelola produk, persediaan, transaksi, dan pesanan
                    Endeisme dengan lebih mudah melalui sistem ini.
                </p>

            </div>

            <div class="welcome-date">
                <span>TANGGAL HARI INI</span>
                <strong>{{ now()->translatedFormat('d F Y') }}</strong>
            </div>

        </section>

        <!-- STATISTIK -->
        <section class="section">

            <div class="section-header">
                <div>
                    <h3>Ringkasan Data</h3>
                    <p>Informasi keseluruhan sistem Endeisme.</p>
                </div>

              
            </div>

            <div class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Produk</span>
                        <div class="stat-icon icon-red">
                            <i data-lucide="package"></i>
                        </div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalProduk, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">Produk terdaftar</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Varian Produk</span>
                        <div class="stat-icon icon-orange">
                            <i data-lucide="layers-3"></i>
                        </div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalVarian, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">Ukuran dan warna produk</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Total Transaksi</span>
                        <div class="stat-icon icon-green">
                            <i data-lucide="receipt-text"></i>
                        </div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalTransaksi, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">Transaksi tercatat</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-label">Pesanan Menunggu</span>
                        <div class="stat-icon icon-black">
                            <i data-lucide="clock"></i>
                        </div>
                    </div>

                    <div class="stat-number">
                        {{ number_format($pesananMenunggu, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">Perlu diperiksa Admin</div>
                </div>

            </div>

        </section>

        <!-- AKSES CEPAT -->
        <section class="section">

            <div class="section-header">
                <div>
                    <h3>Akses Cepat</h3>
                    <p>Pintasan untuk mengakses fitur pengelolaan.</p>
                </div>
            </div>

            <div class="quick-grid">

                <a href="#" class="quick-card">
                    <div class="quick-icon">
                        <i data-lucide="shopping-basket"></i>
                    </div>

                    <h4>Kelola Produk</h4>

                    <p>
                        Tambahkan produk baru, ubah informasi produk,
                        dan kelola katalog pakaian Endeisme.
                    </p>

                    <span class="quick-link">Kelola Produk →</span>
                </a>

                <a href="#" class="quick-card">
                    <div class="quick-icon">
                        <i data-lucide="boxes"></i>
                    </div>

                    <h4>Kelola Stok</h4>

                    <p>
                        Pantau jumlah persediaan, varian produk,
                        dan pencatatan barang masuk.
                    </p>

                    <span class="quick-link">Kelola Stok →</span>
                </a>

                <a href="#" class="quick-card">
                    <div class="quick-icon">
                        <i data-lucide="chart-no-axes-combined"></i>
                    </div>

                    <h4>Laporan Penjualan</h4>

                    <p>
                        Lihat ringkasan transaksi dan informasi
                        penjualan yang tercatat dalam sistem.
                    </p>

                    <span class="quick-link">Lihat Laporan →</span>
                </a>

            </div>

        </section>

        <!-- AKTIVITAS TERBARU -->
        <section class="section">

            <div class="section-header">
                <div>
                    <h3>Aktivitas Terbaru</h3>
                    <p>Riwayat kegiatan yang tercatat dalam sistem Endeisme.</p>
                </div>

                <span class="activity-live">
                    <span class="live-dot"></span>
                    Aktivitas Sistem
                </span>
            </div>

            <div class="activity-card">

                @forelse($aktivitasTerbaru as $aktivitas)

                    <div class="activity-item">

                        <div class="activity-icon
                            {{ $aktivitas['jenis'] === 'transaksi' ? 'activity-red' : '' }}
                            {{ $aktivitas['jenis'] === 'pesanan' ? 'activity-orange' : '' }}
                            {{ $aktivitas['jenis'] === 'stok' ? 'activity-green' : '' }}">

                            <i data-lucide="{{ $aktivitas['ikon'] }}"></i>

                        </div>

                        <div class="activity-content">

                            <h4>{{ $aktivitas['judul'] }}</h4>

                            <p>{{ $aktivitas['keterangan'] }}</p>

                            <span class="activity-time">
                                <i data-lucide="clock-3"></i>
                                {{ $aktivitas['waktu']->diffForHumans() }}
                            </span>

                        </div>

                        <div class="activity-arrow">
                            <i data-lucide="arrow-up-right"></i>
                        </div>

                    </div>

                @empty

                    <div class="activity-empty">

                        <div class="empty-icon">
                            <i data-lucide="clipboard-list"></i>
                        </div>

                        <h4>Belum Ada Aktivitas</h4>

                        <p>
                            Aktivitas transaksi, pesanan, dan stok akan muncul
                            di bagian ini setelah ada kegiatan dalam sistem.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="footer">
            <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
            <span>Admin Management System</span>
        </footer>

    </main>

    <script>
        // Mengaktifkan ikon Lucide
        lucide.createIcons();

        // Sidebar mobile
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuButton = document.getElementById('menuButton');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        menuButton.addEventListener('click', openSidebar);
        overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function () {
            if (window.innerWidth > 700) {
                closeSidebar();
            }
        });
    </script>

</body>
</html>
