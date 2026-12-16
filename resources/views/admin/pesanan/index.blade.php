
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | Endeisme</title>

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

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        button, a, input, select { font: inherit; }
        a { text-decoration: none; }

        /* SIDEBAR - SAMA DENGAN HALAMAN STOK */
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

        .logout-button:hover { background: #352326; }
        .sidebar-overlay { display: none; }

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

        .mobile-menu svg { width: 20px; height: 20px; }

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

        /* SECTION DAN RINGKASAN */
        .section { margin-bottom: 25px; }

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
            grid-template-columns: repeat(4, minmax(0, 1fr));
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

        .stat-icon.orange {
            background: #fff5e9;
            color: #dc8b29;
        }

        .stat-icon.green {
            background: #eaf7ef;
            color: #31965c;
        }

        .stat-icon.dark {
            background: #eeeeef;
            color: #555;
        }

        /* CARD DAN TOOLBAR */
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

        .btn svg { width: 15px; height: 15px; }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-primary:hover { background: var(--red-dark); }

        .btn-light {
            background: #f2f2f3;
            color: #555;
        }

        /* FILTER */
        .filter-form {
            display: grid;
            grid-template-columns: minmax(180px, 2fr) repeat(3, minmax(130px, 1fr)) auto auto;
            gap: 9px;
            margin-bottom: 19px;
            align-items: center;
        }

        .form-control {
            width: 100%;
            border: 1px solid #e5e5e6;
            border-radius: 8px;
            padding: 10px 12px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            color: var(--text);
            background: white;
            min-width: 0;
        }

        .form-control:focus {
            border-color: var(--red);
        }

        /* TABEL */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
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

        tbody tr:last-child td { border-bottom: none; }

        .order-code {
            font-weight: 800;
            color: var(--text);
        }

        .customer-name {
            font-weight: 700;
            color: var(--text);
        }

        .sub-text {
            display: block;
            color: #999;
            font-size: 10px;
            margin-top: 4px;
        }

        .total-item {
            font-weight: 700;
        }

        .total-price {
            font-weight: 800;
            color: var(--red);
            white-space: nowrap;
        }

        /* STATUS */
        .status-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff5e9;
            color: #b8751e;
        }

        .status-diproses {
            background: #eaf2ff;
            color: #3267a8;
        }

        .status-selesai {
            background: #eaf7ef;
            color: #267849;
        }

        .status-dibatalkan {
            background: var(--red-light);
            color: var(--red);
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 190px;
        }

        .status-form select {
            min-width: 110px;
            padding: 7px 8px;
            font-size: 10px;
        }

        .btn-update {
            border: 0;
            background: var(--black);
            color: white;
            border-radius: 7px;
            padding: 8px 9px;
            cursor: pointer;
            font-size: 10px;
            font-weight: 700;
        }

        .btn-update:hover { background: var(--red); }

        /* DETAIL PESANAN */
        .detail-box {
            margin-top: 8px;
            min-width: 230px;
        }

        .detail-box summary {
            cursor: pointer;
            color: var(--red);
            font-size: 10px;
            font-weight: 700;
            list-style: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .detail-box summary::-webkit-details-marker { display: none; }

        .detail-content {
            margin-top: 10px;
            padding: 11px;
            background: #fafafa;
            border: 1px solid var(--border);
            border-radius: 8px;
            min-width: 240px;
        }

        .detail-item {
            padding: 8px 0;
            border-bottom: 1px solid #ededed;
        }

        .detail-item:first-child { padding-top: 0; }
        .detail-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .detail-item strong {
            display: block;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .detail-item span {
            display: block;
            font-size: 10px;
            color: #777;
            line-height: 1.6;
        }

        .note-text {
            white-space: pre-line;
            overflow-wrap: anywhere;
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

        .pagination {
            margin-top: 20px;
            font-size: 11px;
        }

        .pagination nav p { font-size: 11px; }

        /* ALERT */
        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-success {
            background: #eaf7ef;
            color: #267849;
        }

        .alert-error {
            background: var(--red-light);
            color: #a51f2c;
        }

        .validation-errors div { margin: 2px 0; }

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

        /* RESPONSIVE */
        @media(max-width: 1250px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }

            .filter-form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 900px) {
            .main { padding: 27px 24px; }
        }

        @media(max-width: 700px) {
            .sidebar {
                transform: translateX(-100%);
                width: 270px;
            }

            .sidebar.show { transform: translateX(0); }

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

            .page-heading h1 { font-size: 21px; }
            .page-heading p { font-size: 10px; }

            .profile { padding: 7px; }
            .profile-info { display: none; }

            .profile-avatar {
                width: 36px;
                height: 36px;
            }

            .content-card { padding: 16px; }

            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 520px) {
            .stats { grid-template-columns: 1fr; }

            .content-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form { grid-template-columns: 1fr; }

            .section-header { align-items: flex-start; }

            .footer {
                flex-direction: column;
                line-height: 1.6;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<main class="main">

    <!-- HEADER -->
    <header class="topbar">
        <div class="page-heading">
            <button class="mobile-menu" id="menuButton" aria-label="Buka menu">
                <i data-lucide="menu"></i>
            </button>

            <div>
                <h1>Manajemen Pesanan</h1>
                <p>Kelola dan pantau seluruh pesanan pelanggan Endeisme.</p>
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

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            <i data-lucide="circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i data-lucide="circle-alert"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error validation-errors">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- RINGKASAN -->
    <section class="section">
        <div class="section-header">
            <div>
                <h3>Ringkasan Pemesanan</h3>
                <p>Informasi jumlah pesanan dan status pemesanan pelanggan.</p>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-number">
                        {{ number_format($totalPesanan, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">Seluruh pesanan terdaftar</div>
                </div>
                <div class="stat-icon">
                    <i data-lucide="shopping-bag"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Pesanan Pending</div>
                    <div class="stat-number">
                        {{ number_format($pesananPending, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">Menunggu konfirmasi admin</div>
                </div>
                <div class="stat-icon orange">
                    <i data-lucide="clock-3"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Pesanan Selesai</div>
                    <div class="stat-number">
                        {{ number_format($pesananSelesai, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">Pesanan telah diselesaikan</div>
                </div>
                <div class="stat-icon green">
                    <i data-lucide="check-circle"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Pesanan Hari Ini</div>
                    <div class="stat-number">
                        {{ number_format($pesananHariIni, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">Pesanan masuk hari ini</div>
                </div>
                <div class="stat-icon dark">
                    <i data-lucide="calendar-days"></i>
                </div>
            </div>

        </div>
    </section>

    <!-- DAFTAR PESANAN -->
    <section class="section">
        <div class="section-header">
            <div>
                <h3>Daftar Pesanan</h3>
                <p>Lihat informasi pelanggan, produk, jumlah, dan status pesanan.</p>
            </div>
        </div>

        <div class="content-card">

            <div class="content-toolbar">
                <div>
                    <h3>Data Pemesanan</h3>
                    <p>Kelola seluruh pesanan pelanggan Endeisme.</p>
                </div>
            </div>

            <!-- FILTER -->
            <form action="{{ route('admin.pesanan.index') }}" method="GET" class="filter-form">

                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    value="{{ $kataKunci }}"
                    placeholder="Cari kode, nama, atau nomor HP..."
                >

                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach($daftarStatus as $key => $label)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <input
                    type="date"
                    name="tanggal_mulai"
                    class="form-control"
                    value="{{ $tanggalMulai }}"
                    title="Tanggal mulai"
                >

                <input
                    type="date"
                    name="tanggal_akhir"
                    class="form-control"
                    value="{{ $tanggalAkhir }}"
                    title="Tanggal akhir"
                >

                <button type="submit" class="btn btn-primary">
                    <i data-lucide="search"></i>
                    Filter
                </button>

                @if($kataKunci || $status || $tanggalMulai || $tanggalAkhir)
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light">
                        <i data-lucide="rotate-ccw"></i>
                        Reset
                    </a>
                @endif

            </form>

            <!-- TABEL -->
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th width="50">NO.</th>
                            <th>KODE PESANAN</th>
                            <th>PELANGGAN</th>
                            <th>PRODUK</th>
                            <th>TOTAL ITEM</th>
                            <th>TOTAL HARGA</th>
                            <th>STATUS</th>
                            <th>UBAH STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanan as $index => $item)

                            @php
                                $statusClass = match($item->status_pesanan) {
                                    'pending' => 'status-pending',
                                    'diproses' => 'status-diproses',
                                    'selesai' => 'status-selesai',
                                    'dibatalkan' => 'status-dibatalkan',
                                    default => 'status-pending',
                                };

                                $totalHarga = $item->detail->sum('subtotal');

                                $statusLabel = $daftarStatus[$item->status_pesanan]
                                    ?? ucfirst($item->status_pesanan);
                            @endphp

                            <tr>
                                <td>{{ $pesanan->firstItem() + $index }}</td>

                                <td>
                                    <span class="order-code">
                                        {{ $item->kode_pesanan ?? '-' }}
                                    </span>
                                    <span class="sub-text">
                                        {{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $item->nama_pelanggan }}
                                    </span>
                                    <span class="sub-text">
                                        {{ $item->no_hp }}
                                    </span>
                                </td>

                                <td>
                                    <span class="product-name">
                                        {{ $item->detail_count }} jenis produk
                                    </span>

                                    <details class="detail-box">
                                        <summary>
                                            <i data-lucide="eye"></i>
                                            Lihat detail
                                        </summary>

                                        <div class="detail-content">
                                            @forelse($item->detail as $detail)
                                                <div class="detail-item">
                                                    <strong>{{ $detail->nama_produk }}</strong>

                                                    <span>
                                                        Desain: {{ $detail->desain ?: '-' }}
                                                    </span>

                                                    <span>
                                                        Warna: {{ $detail->warna ?: '-' }}
                                                    </span>

                                                    <span>
                                                        Ukuran: {{ $detail->ukuran ?: '-' }}
                                                    </span>

                                                    <span>
                                                        Jumlah: {{ $detail->jumlah }}
                                                    </span>

                                                    <span>
                                                        Harga: Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                                    </span>

                                                    <span>
                                                        Subtotal: Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @empty
                                                <span>Belum ada rincian produk.</span>
                                            @endforelse

                                            @if($item->catatan)
                                                <div class="detail-item">
                                                    <strong>Catatan Pelanggan</strong>
                                                    <span class="note-text">{{ $item->catatan }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </details>
                                </td>

                                <td>
                                    <span class="total-item">
                                        {{ number_format($item->total_item, 0, ',', '.') }} item
                                    </span>
                                </td>

                                <td>
                                    <span class="total-price">
                                        Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('admin.pesanan.updateStatus', $item->id_pesanan) }}"
                                        method="POST"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <select name="status_pesanan" class="form-control" required>
                                            @foreach($daftarStatus as $key => $label)
                                                <option
                                                    value="{{ $key }}"
                                                    {{ $item->status_pesanan === $key ? 'selected' : '' }}
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn-update" title="Simpan status">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i data-lucide="package-open"></i>
                                        <p>Belum ada data pesanan yang ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $pesanan->links() }}
            </div>

        </div>
    </section>

    <footer class="footer">
        <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
        <span>Admin Management System</span>
    </footer>

</main>

<script>
    // Tampilkan ikon Lucide
    lucide.createIcons();

    // Sidebar mobile
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuButton = document.getElementById('menuButton');

    function openSidebar() {
        if (sidebar) sidebar.classList.add('show');
        if (overlay) overlay.classList.add('show');
    }

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('show');
        if (overlay) overlay.classList.remove('show');
    }

    if (menuButton) {
        menuButton.addEventListener('click', openSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 700) closeSidebar();
    });
</script>

</body>
</html>
