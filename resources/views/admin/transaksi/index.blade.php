
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi | Endeisme</title>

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
            min-height: 100vh;
        }

        button, input, select {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR - MENGIKUTI DESAIN HALAMAN STOK */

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
            overflow-x: hidden;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 3px 8px 25px;
            border-bottom: 1px solid #393939;
            flex-shrink: 0;
        }

        .brand img {
            width: 47px;
            height: 47px;
            min-width: 47px;
            object-fit: contain;
            background: white;
            padding: 4px;
            border-radius: 10px;
        }

        .brand h2 {
            font-size: 17px;
            letter-spacing: 1.2px;
            font-weight: 800;
            color: white;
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
            white-space: nowrap;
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
            flex-shrink: 0;
        }

        .sidebar-bottom form {
            width: 100%;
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

        /* MAIN DAN HEADER */

        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 30px 36px;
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

        /* ALERT */

        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 11px;
            line-height: 1.7;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .alert-success {
            background: #eaf7ef;
            color: #267849;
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
            font-size: 25px;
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

        /* DAFTAR TRANSAKSI */

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 22px;
            min-width: 0;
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

        .data-count {
            padding: 7px 11px;
            background: #f2f2f3;
            color: #666;
            border-radius: 7px;
            font-size: 10px;
            white-space: nowrap;
        }

        /* FILTER */

        .filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 1.5fr) repeat(2, minmax(130px, 1fr));
            gap: 9px;
            margin-bottom: 18px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-width: 0;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-size: 11px;
            color: var(--text);
            background: white;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--red);
        }

        .filter-actions {
            display: flex;
            gap: 9px;
            grid-column: 1 / -1;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 8px;
            padding: 11px 15px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-primary:hover {
            background: var(--red-dark);
        }

        .btn-light {
            background: #f2f2f3;
            color: #555;
        }

        .btn-light:hover {
            background: #e8e8e8;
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
            padding: 13px 12px;
            background: #fafafa;
            color: #777;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fdfafa;
        }

        .transaction-code {
            font-weight: 700;
            color: var(--text);
        }

        .sub-text {
            display: block;
            color: #999;
            font-size: 10px;
            margin-top: 4px;
        }

        .cashier-name {
            font-weight: 600;
            color: #444;
        }

        .payment-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            background: #f2f2f3;
            color: #555;
        }

        .payment-cash {
            background: #eaf7ef;
            color: #267849;
        }

        .payment-transfer {
            background: #edf4ff;
            color: #2860a8;
        }

        .payment-qris {
            background: #f1edff;
            color: #6842ad;
        }

        .total-cell {
            font-size: 12px;
            font-weight: 800;
            color: var(--red);
            white-space: nowrap;
        }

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
            flex-wrap: wrap;
            gap: 4px;
        }

        .pagination nav a,
        .pagination nav span[aria-current="page"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: #666;
            background: white;
            text-decoration: none;
        }

        .pagination nav span[aria-current="page"] span {
            background: var(--red);
            border-color: var(--red);
            color: white;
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

        /* RESPONSIVE - SAMA DENGAN HALAMAN STOK */

        @media(max-width: 1100px) {
            .main {
                padding: 27px 24px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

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
                flex-shrink: 0;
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

            .content-card {
                padding: 16px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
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

            .filter-actions {
                flex-wrap: wrap;
            }

            .section-header {
                align-items: flex-start;
            }

            .footer {
                flex-direction: column;
                line-height: 1.6;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    @include('partials.sidebar')

    {{-- KONTEN UTAMA --}}
    <main class="main">

        <header class="topbar">
            <div class="page-heading">

                <button type="button" class="mobile-menu" id="menuButton" aria-label="Buka menu">
                    <i data-lucide="menu"></i>
                </button>

                <div>
                    <h1>Manajemen Transaksi</h1>
                    <p>Kelola dan pantau seluruh transaksi penjualan Endeisme.</p>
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

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i data-lucide="circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- RINGKASAN TRANSAKSI --}}
        <section class="section">

            <div class="section-header">
                <div>
                    <h3>Ringkasan Penjualan</h3>
                    <p>Informasi transaksi dan pendapatan penjualan Endeisme.</p>
                </div>
            </div>

            <div class="stats">

                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-number">
                            {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">Seluruh transaksi yang tercatat</div>
                    </div>

                    <div class="stat-icon">
                        <i data-lucide="receipt-text"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-label">Total Pendapatan</div>
                        <div class="stat-number">
                            Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">Akumulasi total pembayaran</div>
                    </div>

                    <div class="stat-icon green">
                        <i data-lucide="wallet"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-label">Transaksi Hari Ini</div>
                        <div class="stat-number">
                            {{ number_format($transaksiHariIni ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">Transaksi berdasarkan tanggal hari ini</div>
                    </div>

                    <div class="stat-icon orange">
                        <i data-lucide="calendar-check"></i>
                    </div>
                </div>

            </div>
        </section>

        {{-- DAFTAR TRANSAKSI --}}
        <section class="section">

            <div class="section-header">
                <div>
                    <h3>Riwayat Transaksi</h3>
                    <p>Daftar transaksi yang dilakukan melalui sistem kasir.</p>
                </div>
            </div>

            <div class="content-card">

                <div class="content-toolbar">
                    <div>
                        <h3>Data Penjualan</h3>
                        <p>Informasi kode transaksi, kasir, tanggal, dan pembayaran.</p>
                    </div>

                    <span class="data-count">
                        {{ $transaksi->total() }} data
                    </span>
                </div>

                {{-- FILTER --}}
                <form action="{{ route('admin.transaksi.index') }}" method="GET" class="filter-form">

                    <input
                        type="text"
                        name="kata_kunci"
                        value="{{ $kataKunci ?? request('kata_kunci') }}"
                        placeholder="Cari kode transaksi atau nama kasir..."
                    >

                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ $tanggalMulai ?? request('tanggal_mulai') }}"
                        aria-label="Tanggal mulai"
                    >

                    <input
                        type="date"
                        name="tanggal_akhir"
                        value="{{ $tanggalAkhir ?? request('tanggal_akhir') }}"
                        aria-label="Tanggal akhir"
                    >

                    <select name="metode">
                        <option value="">Semua pembayaran</option>
                        <option value="tunai" {{ ($metode ?? request('metode')) == 'tunai' ? 'selected' : '' }}>
                            Tunai
                        </option>
                        <option value="transfer" {{ ($metode ?? request('metode')) == 'transfer' ? 'selected' : '' }}>
                            Transfer
                        </option>
                        <option value="qris" {{ ($metode ?? request('metode')) == 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>
                    </select>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i data-lucide="search"></i>
                            Cari Data
                        </button>

                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light">
                            <i data-lucide="rotate-ccw"></i>
                            Reset
                        </a>
                    </div>

                </form>

                {{-- TABEL --}}
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th width="55">NO.</th>
                                <th>KODE TRANSAKSI</th>
                                <th>KASIR</th>
                                <th>TANGGAL</th>
                                <th>METODE PEMBAYARAN</th>
                                <th>TOTAL BAYAR</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transaksi as $index => $item)
                                <tr>

                                    <td>
                                        {{ $transaksi->firstItem() + $index }}
                                    </td>

                                    <td>
                                        <span class="transaction-code">
                                            {{ $item->kode_transaksi ?? '-' }}
                                        </span>

                                        <span class="sub-text">
                                            ID: {{ $item->id_transaksi ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="cashier-name">
                                            {{ $item->nama_kasir ?? 'Tidak diketahui' }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($item->tanggal_transaksi)
                                            <strong>
                                                {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                                            </strong>

                                            <span class="sub-text">
                                                {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('H:i') }}
                                                WITA
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @php
                                            $kelasMetode = match(strtolower($item->metode_pembayaran ?? '')) {
                                                'tunai' => 'payment-cash',
                                                'transfer' => 'payment-transfer',
                                                'qris' => 'payment-qris',
                                                default => ''
                                            };
                                        @endphp

                                        <span class="payment-badge {{ $kelasMetode }}">
                                            {{ strtoupper($item->metode_pembayaran ?? '-') }}
                                        </span>
                                    </td>

                                    <td class="total-cell">
                                        Rp {{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i data-lucide="package-open"></i>
                                            <p>Belum ada data transaksi yang cocok dengan pencarian.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="pagination">
                    {{ $transaksi->withQueryString()->links() }}
                </div>

            </div>
        </section>

        <footer class="footer">
            <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
            <span>Admin Management System</span>
        </footer>

    </main>

    {{-- JAVASCRIPT SIDEBAR RESPONSIVE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const menuButton = document.getElementById('menuButton');

            function openSidebar() {
                if (!sidebar || !overlay) return;

                sidebar.classList.add('show');
                overlay.classList.add('show');
            }

            function closeSidebar() {
                if (!sidebar || !overlay) return;

                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }

            if (menuButton) {
                menuButton.addEventListener('click', function () {
                    if (sidebar.classList.contains('show')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            window.addEventListener('resize', function () {
                if (window.innerWidth > 700) {
                    closeSidebar();
                }
            });

        });
    </script>

</body>
</html>
