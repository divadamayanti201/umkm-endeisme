{{-- resources/views/admin/transaksi/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | Endeisme</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Library ikon Lucide --}}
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

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        button, input, select {
            font: inherit;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR - KONSISTEN DENGAN HALAMAN STOK */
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
            overflow-y: auto;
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
            flex-shrink: 0;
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
            font-weight: 700;
            box-shadow: 0 5px 14px rgba(180,35,50,.22);
        }

        .nav-icon {
            width: 21px;
            height: 21px;
            min-width: 21px;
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

        .logout-button svg {
            width: 18px;
            height: 18px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px 36px 40px;
        }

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

        .eyebrow {
            font-size: 11px;
            color: #999;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        .mobile-menu {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            border-radius: 9px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .mobile-menu svg {
            width: 20px;
            height: 20px;
        }

        /* PROFIL ADMIN */
        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            flex-shrink: 0;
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

        /* NOTIFIKASI */
        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 11px;
            line-height: 1.7;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .alert-success {
            background: #eaf7ef;
            color: #267849;
        }

        .alert-error {
            background: var(--red-light);
            color: #a51f2c;
        }

        /* RINGKASAN TRANSAKSI */
        .section {
            margin-bottom: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 19px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 0;
        }

        .stat-label {
            color: #777;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .stat-description {
            color: #999;
            font-size: 10px;
            margin-top: 4px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--red-light);
            color: var(--red);
        }

        .stat-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 1.8;
        }

        .stat-icon.green {
            background: #eaf7ef;
            color: #31965c;
        }

        .stat-icon.orange {
            background: #fff5e9;
            color: #dc8b29;
        }

        /* PANEL TRANSAKSI */
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 22px;
        }

        .content-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 19px;
        }

        .content-toolbar h3 {
            font-size: 15px;
            font-weight: 800;
        }

        .content-toolbar p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* FORM FILTER */
        .filter-form {
            display: flex;
            gap: 9px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .field {
            height: 42px;
            border: 1px solid #e5e5e6;
            border-radius: 8px;
            padding: 0 12px;
            background: white;
            color: #555;
            font-size: 11px;
            outline: none;
            min-width: 0;
        }

        .field:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(180,35,50,.07);
        }

        .search {
            min-width: 220px;
            flex: 1;
        }

        /* TOMBOL */
        .btn {
            height: 42px;
            padding: 0 16px;
            border: none;
            border-radius: 8px;
            background: var(--red);
            color: white;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--red-dark);
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .btn-light {
            background: #f2f2f3;
            color: #555;
        }

        .btn-light:hover {
            background: #e7e7e8;
        }

        /* TABEL */
        .table-wrap {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            background: #fafafa;
            color: #777;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            white-space: nowrap;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 11px;
            color: #555;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fdfbfb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .code {
            font-weight: 800;
            color: #282828;
        }

        .date {
            display: block;
            font-size: 10px;
            color: #999;
            margin-top: 4px;
        }

        .money {
            font-weight: 800;
            color: #262626;
            white-space: nowrap;
        }

        /* LABEL METODE PEMBAYARAN */
        .pill {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .cash {
            background: #eaf7ef;
            color: #28784b;
        }

        .transfer {
            background: #edf3ff;
            color: #4167a8;
        }

        .qris {
            background: #fff2df;
            color: #a66b16;
        }

        .other {
            background: #f2f2f3;
            color: #666;
        }

        /* DATA KOSONG */
        .empty-state {
            text-align: center;
            padding: 38px 15px;
            color: #999;
            font-size: 11px;
        }

        .empty-state svg {
            width: 27px;
            height: 27px;
            margin-bottom: 10px;
            color: #aaa;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 20px;
            font-size: 11px;
        }

        .pagination nav p {
            font-size: 11px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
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
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-form .search {
                flex-basis: 100%;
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

            .mobile-menu {
                display: flex;
            }

            .topbar {
                align-items: flex-start;
                margin-bottom: 22px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .subtitle {
                font-size: 10px;
                line-height: 1.5;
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

            .content-card {
                padding: 16px;
            }
        }

        @media(max-width: 520px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .content-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form {
                align-items: stretch;
            }

            .filter-form > * {
                width: 100%;
                flex-basis: 100%;
            }

            .search {
                min-width: 100%;
            }

            .section-header {
                align-items: flex-start;
            }

            .footer {
                flex-direction: column;
                line-height: 1.6;
            }

            .pagination {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    {{-- KONTEN UTAMA --}}
    <main class="main">

        {{-- HEADER --}}
        <header class="topbar">
            <div class="page-heading">
                <button
                    class="mobile-menu"
                    id="menuButton"
                    type="button"
                    aria-label="Buka menu"
                >
                    <i data-lucide="menu"></i>
                </button>

                <div>
                    <div class="eyebrow">Manajemen Penjualan</div>
                    <h1>Data Transaksi</h1>
                    <p class="subtitle">
                        Kelola dan pantau seluruh transaksi penjualan Endeisme.
                    </p>
                </div>
            </div>

            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->nama ?? auth()->user()->name ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i data-lucide="circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i data-lucide="circle-alert"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i data-lucide="circle-alert"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif