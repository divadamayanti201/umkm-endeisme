{{-- resources/views/admin/transaksi/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - Endeisme</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #f7f7f8;
            --bg-surface: #ffffff;
            --bg-sidebar: #202020;
            --text-main: #242424;
            --text-muted: #888888;
            --border-color: #ededed;
            --accent: #b42332;
            --accent-soft: #fae9eb;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--bg-sidebar);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 25px 17px;
            z-index: 30;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 24px;
            border-bottom: 1px solid #393939;
        }

        .brand img {
            width: 43px;
            height: 43px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            padding: 4px;
            flex-shrink: 0;
        }

        .brand h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .brand p {
            margin: 3px 0 0;
            color: #aaaaaa;
            font-size: 11px;
        }

        .menu-label {
            font-size: 10px;
            color: #888888;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 22px 12px 10px;
        }

        .nav-menu {
            display: grid;
            gap: 5px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 7px;
            color: #c9c9c9;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .nav-menu a:hover {
            background: #303030;
            color: #ffffff;
        }

        .nav-menu a.active {
            background: var(--accent);
            color: #ffffff;
            font-weight: 700;
        }

        .nav-icon {
            width: 19px;
            height: 19px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-icon svg {
            width: 17px;
            height: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #393939;
            padding-top: 15px;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 0;
            background: transparent;
            color: #dddddd;
            text-align: left;
            padding: 12px 13px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .logout-button:hover {
            background: #303030;
            color: #ffffff;
        }

        .logout-button svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 25;
        }

        /* Main Area */
        .main {
            flex: 1;
            margin-left: 260px;
            padding: 30px 34px 40px;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .eyebrow {
            font-size: 11px;
            color: #999999;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        h1 {
            font-size: 25px;
            margin: 0;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-surface);
            padding: 8px 13px;
            border: 1px solid #eeeeee;
            border-radius: 9px;
            flex-shrink: 0;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f8e8ea;
            color: var(--accent);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 13px;
        }

        .profile strong {
            font-size: 12px;
            display: block;
        }

        .profile small {
            font-size: 10px;
            color: #999999;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            background: #eaf7ef;
            color: #247344;
            font-size: 13px;
            margin-bottom: 18px;
            border: 1px solid #cdebd9;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat {
            position: relative;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 19px 20px;
            box-shadow: 0 2px 8px rgba(21, 21, 21, 0.03);
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
            padding-right: 44px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 9px;
            letter-spacing: -0.5px;
        }

        .stat-value--money {
            font-size: 21px;
        }

        .stat-note {
            font-size: 11px;
            color: #aaaaaa;
            margin-top: 5px;
        }

        .stat-icon {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 37px;
            height: 37px;
            border-radius: 9px;
            background: var(--accent-soft);
            color: var(--accent);
            display: grid;
            place-items: center;
            font-size: 15px;
            font-weight: 700;
        }

        .panel {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 21px;
            box-shadow: 0 2px 8px rgba(21, 21, 21, 0.03);
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .panel-head h2 {
            font-size: 16px;
            margin: 0;
            font-weight: 800;
        }

        .panel-head p {
            font-size: 12px;
            color: #999999;
            margin: 5px 0 0;
        }

        .filter-form {
            display: flex;
            gap: 9px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 17px;
        }

        .field {
            height: 39px;
            border: 1px solid #e5e5e5;
            border-radius: 7px;
            padding: 0 11px;
            background: #ffffff;
            color: #555555;
            font-size: 12px;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .field:focus {
            border-color: var(--accent);
        }

        .search {
            min-width: 220px;
            flex: 1;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 39px;
            padding: 0 15px;
            border: 0;
            border-radius: 7px;
            background: var(--accent);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s ease, background 0.2s ease;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .btn-light {
            background: #f3f3f3;
            color: #555555;
        }

        .btn-light:hover {
            background: #e9e9e9;
            opacity: 1;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            background: #fafafa;
            color: var(--text-muted);
            font-size: 10px;
            letter-spacing: 0.7px;
            padding: 13px 12px;
            font-weight: 800;
            border-top: 1px solid #eeeeee;
            border-bottom: 1px solid #eeeeee;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 12px;
            color: #555555;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fdfbfb;
        }

        .code {
            font-weight: 800;
            color: #282828;
        }

        .date {
            font-size: 11px;
            color: #999999;
            margin-top: 4px;
        }

        .money {
            font-weight: 800;
            color: #262626;
            white-space: nowrap;
        }

        .pill {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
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

        .empty {
            text-align: center;
            padding: 38px 15px;
            color: #999999;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
            font-size: 12px;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .pagination a,
        .pagination span {
            padding: 7px 10px;
            border: 1px solid #eeeeee;
            border-radius: 6px;
        }

        .pagination [aria-current="page"] span {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        .footer {
            display: flex;
            justify-content: space-between;
            color: #aaaaaa;
            font-size: 10px;
            margin-top: 25px;
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: var(--bg-sidebar);
            color: #ffffff;
            border-radius: 7px;
            padding: 9px 12px;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar.open + .sidebar-overlay {
                display: block;
            }

            .main {
                margin-left: 0;
                padding: 23px 18px;
            }

            .mobile-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .topbar {
                align-items: flex-start;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .profile {
                padding: 6px;
            }

            .profile > div:last-child {
                display: none;
            }

            .panel {
                padding: 14px;
            }

            .panel-head {
                display: block;
            }

            .filter-form > * {
                width: 100%;
            }

            .footer {
                display: block;
                line-height: 2;
            }
        }
    </style>
</head>
<body>
<div class="layout">
    @include('partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div style="display:flex;align-items:flex-start;gap:12px">
                <button class="mobile-toggle" type="button" onclick="toggleSidebar()" aria-label="Buka menu">☰</button>
                <div>
                    <div class="eyebrow">Manajemen Penjualan</div>
                    <h1>Data Transaksi</h1>
                    <div class="subtitle">Kelola dan pantau seluruh transaksi penjualan Endeisme.</div>
                </div>
            </div>
            <div class="profile">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div>
                    <strong>{{ auth()->user()->nama ?? auth()->user()->name ?? 'Administrator' }}</strong>
                    <small>Administrator</small>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <section class="stats">
            <div class="stat">
                <span class="stat-icon">▧</span>
                <div class="stat-label">TOTAL TRANSAKSI</div>
                <div class="stat-value">{{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</div>
                <div class="stat-note">Seluruh transaksi yang tercatat</div>
            </div>
            <div class="stat">
                <span class="stat-icon">Rp</span>
                <div class="stat-label">TOTAL PENDAPATAN</div>
                <div class="stat-value stat-value--money">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
                <div class="stat-note">Akumulasi total pembayaran</div>
            </div>
            <div class="stat">
                <span class="stat-icon">◷</span>
                <div class="stat-label">TRANSAKSI HARI INI</div>
                <div class="stat-value">{{ number_format($transaksiHariIni ?? 0, 0, ',', '.') }}</div>
                <div class="stat-note">Transaksi berdasarkan tanggal hari ini</div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Riwayat Transaksi</h2>
                    <p>Daftar transaksi yang dilakukan melalui sistem kasir.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="filter-form">
                <input class="field search" type="text" name="cari" value="{{ $kataKunci ?? '' }}" placeholder="Cari kode transaksi atau nama kasir...">
                <input class="field" type="date" name="tanggal_mulai" value="{{ $tanggalMulai ?? '' }}" aria-label="Tanggal mulai">
                <input class="field" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir ?? '' }}" aria-label="Tanggal akhir">
                <select class="field" name="metode" aria-label="Metode pembayaran">
                    <option value="">Semua pembayaran</option>
                    <option value="tunai" @selected(($metode ?? '') === 'tunai')>Tunai</option>
                    <option value="transfer" @selected(($metode ?? '') === 'transfer')>Transfer</option>
                    <option value="qris" @selected(($metode ?? '') === 'qris')>QRIS</option>
                </select>
                <button class="btn" type="submit">Cari Data</button>
                <a class="btn btn-light" href="{{ route('admin.transaksi.index') }}">Reset</a>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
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
                            <td>{{ $transaksi->firstItem() + $index }}</td>
                            <td>
                                <div class="code">{{ $item->kode_transaksi }}</div>
                                <div class="date">ID: {{ $item->id_transaksi }}</div>
                            </td>
                            <td>{{ $item->nama_kasir ?? 'Tidak diketahui' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                                <div class="date">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('H:i') }} WITA</div>
                            </td>
                            <td>
                                @php
                                    $kelasMetode = match($item->metode_pembayaran) {
                                        'tunai' => 'cash',
                                        'transfer' => 'transfer',
                                        'qris' => 'qris',
                                        default => ''
                                    };
                                @endphp
                                <span class="pill {{ $kelasMetode }}">{{ strtoupper($item->metode_pembayaran ?? '-') }}</span>
                            </td>
                            <td class="money">Rp {{ number_format($item->total_bayar ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"><div class="empty">Belum ada data transaksi yang cocok dengan pencarian.</div></td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">{{ $transaksi->links() }}</div>
        </section>

        <footer class="footer">
            <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
            <span>Admin Management System</span>
        </footer>
    </main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    if (window.lucide) {
        window.lucide.createIcons();
    }
    function toggleSidebar() {
        document.getElementById('sidebar')?.classList.toggle('open');
    }
    document.getElementById('sidebarOverlay')?.addEventListener('click', function () {
        document.getElementById('sidebar')?.classList.remove('open');
    });
</script>
</body>
</html>