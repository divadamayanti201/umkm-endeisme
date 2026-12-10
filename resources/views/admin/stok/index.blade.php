<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok Barang | Endeisme</title>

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
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }
        button, a, input, select, textarea { font: inherit; }
        a { text-decoration: none; }

        /* SIDEBAR - sama dengan Dashboard dan Kategori */
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0;
            z-index: 100; background: var(--black); color: white; padding: 25px 17px;
            display: flex; flex-direction: column; transition: transform .3s ease;
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 3px 8px 25px; border-bottom: 1px solid #393939; }
        .brand img { width: 47px; height: 47px; object-fit: contain; background: white; padding: 4px; border-radius: 10px; }
        .brand h2 { font-size: 17px; letter-spacing: 1.2px; font-weight: 800; }
        .brand p { color: #a5a5a5; font-size: 11px; margin-top: 4px; }
        .menu-label { color: #777; font-size: 10px; font-weight: 700; letter-spacing: 1.5px; margin: 29px 11px 12px; }
        .nav-menu { display: flex; flex-direction: column; gap: 5px; }
        .nav-menu a {
            display: flex; align-items: center; gap: 13px; padding: 12px 13px; color: #bcbcbc;
            font-size: 13px; font-weight: 500; border-radius: 8px; transition: .2s;
        }
        .nav-menu a:hover { background: #303030; color: white; }
        .nav-menu a.active { background: var(--red); color: white; box-shadow: 0 5px 14px rgba(180,35,50,.22); }
        .nav-icon { width: 21px; height: 21px; display: flex; align-items: center; justify-content: center; }
        .nav-icon svg { width: 18px; height: 18px; stroke-width: 1.8; }
        .sidebar-bottom { margin-top: auto; border-top: 1px solid #393939; padding-top: 17px; }
        .logout-button {
            width: 100%; background: transparent; border: none; color: #ffb4ba; text-align: left;
            padding: 12px 13px; border-radius: 8px; cursor: pointer; font-size: 13px;
            transition: .2s; display: flex; align-items: center; gap: 12px;
        }
        .logout-button:hover { background: #352326; }
        .sidebar-overlay { display: none; }

        /* MAIN DAN HEADER - sama dengan Dashboard dan Kategori */
        .main { margin-left: var(--sidebar-width); min-height: 100vh; padding: 30px 36px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 27px; }
        .page-heading { display: flex; align-items: center; gap: 13px; }
        .page-heading h1 { font-size: 25px; font-weight: 800; letter-spacing: -.6px; }
        .page-heading p { font-size: 12px; color: var(--muted); margin-top: 5px; }
        .mobile-menu { display: none; border: 1px solid var(--border); background: white; width: 42px; height: 42px; border-radius: 9px; cursor: pointer; }
        .mobile-menu svg { width: 20px; height: 20px; }
        .profile { display: flex; align-items: center; gap: 11px; background: white; padding: 9px 14px; border: 1px solid var(--border); border-radius: 10px; }
        .profile-avatar { width: 39px; height: 39px; display: grid; place-items: center; background: var(--red-light); color: var(--red); border-radius: 10px; font-size: 17px; font-weight: 800; }
        .profile-info strong { display: block; font-size: 12px; }
        .profile-info span { display: block; color: var(--muted); font-size: 10px; margin-top: 3px; }

        /* KONTEN STOK */
        .section { margin-bottom: 25px; }
        .section-header { display: flex; justify-content: space-between; align-items: end; gap: 15px; margin-bottom: 16px; }
        .section-header h3 { font-size: 16px; font-weight: 800; }
        .section-header p { color: var(--muted); font-size: 11px; margin-top: 5px; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .stat-card { background: white; border: 1px solid var(--border); border-radius: 12px; padding: 19px 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .stat-label { color: #777; font-size: 11px; font-weight: 600; }
        .stat-number { font-size: 27px; font-weight: 800; letter-spacing: -.8px; margin-top: 8px; }
        .stat-description { color: #999; font-size: 10px; margin-top: 4px; }
        .stat-icon { width: 42px; height: 42px; min-width: 42px; display: grid; place-items: center; border-radius: 11px; background: var(--red-light); color: var(--red); }
        .stat-icon svg { width: 21px; height: 21px; stroke-width: 1.8; }
        .stat-icon.orange { background: #fff5e9; color: #dc8b29; }
        .stat-icon.green { background: #eaf7ef; color: #31965c; }

        .content-card { background: white; border: 1px solid var(--border); border-radius: 13px; padding: 22px; }
        .content-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 19px; }
        .content-toolbar h3 { font-size: 15px; font-weight: 800; }
        .content-toolbar p { color: var(--muted); font-size: 11px; margin-top: 5px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: none; border-radius: 8px; padding: 11px 15px; cursor: pointer; font-size: 11px; font-weight: 700; transition: .2s; white-space: nowrap; }
        .btn svg { width: 15px; height: 15px; }
        .btn-primary { background: var(--red); color: white; }
        .btn-primary:hover { background: var(--red-dark); }
        .btn-light { background: #f2f2f3; color: #555; }
        .search-form { display: flex; gap: 9px; margin-bottom: 18px; }
        .search-input { width: 310px; max-width: 100%; padding: 10px 13px; border: 1px solid var(--border); border-radius: 8px; outline: none; font-size: 11px; color: var(--text); background: white; }
        .search-input:focus, .form-control:focus { border-color: var(--red); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 850px; }
        th { text-align: left; padding: 13px 12px; background: #fafafa; color: #777; font-size: 10px; font-weight: 700; white-space: nowrap; }
        td { padding: 14px 12px; border-bottom: 1px solid #f0f0f0; font-size: 11px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        .product-name { font-weight: 700; color: var(--text); }
        .sub-text { display: block; color: #999; font-size: 10px; margin-top: 4px; }
        .stock-number { font-size: 12px; font-weight: 800; }
        .stock-badge { display: inline-block; padding: 5px 9px; border-radius: 6px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .stock-safe { background: #eaf7ef; color: #267849; }
        .stock-low { background: #fff5e9; color: #b8751e; }
        .stock-empty { background: var(--red-light); color: var(--red); }
        .empty-state { text-align: center; padding: 38px 15px; color: #999; font-size: 11px; }
        .empty-state svg { width: 27px; height: 27px; margin-bottom: 10px; color: #aaa; }
        .pagination { margin-top: 20px; font-size: 11px; }
        .pagination nav p { font-size: 11px; }
        .alert { padding: 13px 15px; border-radius: 9px; margin-bottom: 17px; font-size: 11px; line-height: 1.7; }
        .alert-success { background: #eaf7ef; color: #267849; }
        .alert-error { background: var(--red-light); color: #a51f2c; }
        .validation-errors { margin-bottom: 16px; }
        .validation-errors div { margin: 2px 0; }
        .footer { border-top: 1px solid #e9e9e9; padding-top: 18px; margin-top: 38px; color: #999; font-size: 10px; display: flex; justify-content: space-between; gap: 12px; }

        /* MODAL CATAT STOK */
        .modal { display: none; position: fixed; inset: 0; z-index: 200; background: rgba(0,0,0,.48); align-items: center; justify-content: center; padding: 18px; }
        .modal.show { display: flex; }
        .modal-box { width: 100%; max-width: 480px; max-height: 90vh; overflow-y: auto; background: white; border-radius: 13px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,.18); }
        .modal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 21px; }
        .modal-header h2 { font-size: 16px; font-weight: 800; }
        .modal-close { border: 0; background: transparent; color: #888; font-size: 23px; cursor: pointer; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 7px; }
        .form-control { width: 100%; border: 1px solid #e5e5e6; border-radius: 8px; padding: 11px 12px; outline: none; font-family: inherit; font-size: 11px; color: var(--text); background: white; }
        textarea.form-control { min-height: 85px; resize: vertical; }
        .form-hint { color: #999; font-size: 10px; margin-top: 6px; line-height: 1.5; }
        .form-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 21px; }

        @media(max-width: 1100px) {
            .main { padding: 27px 24px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media(max-width: 700px) {
            .sidebar { transform: translateX(-100%); width: 270px; }
            .sidebar.show { transform: translateX(0); }
            .sidebar-overlay.show { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 90; }
            .main { margin-left: 0; padding: 20px 16px; }
            .topbar { align-items: flex-start; margin-bottom: 22px; }
            .mobile-menu { display: grid; place-items: center; }
            .page-heading h1 { font-size: 21px; }
            .page-heading p { font-size: 10px; }
            .profile { padding: 7px; }
            .profile-info { display: none; }
            .profile-avatar { width: 36px; height: 36px; }
            .content-card { padding: 16px; }
        }
        @media(max-width: 520px) {
            .stats { grid-template-columns: 1fr; }
            .content-toolbar { align-items: flex-start; flex-direction: column; }
            .search-form { flex-wrap: wrap; }
            .search-input { width: 100%; }
            .section-header { align-items: flex-start; }
            .footer { flex-direction: column; line-height: 1.6; }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR: desain disamakan dengan Dashboard dan Kategori -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-endeisme.jfif') }}" alt="Logo Endeisme">
            <div><h2>ENDEISME</h2><p>Management System</p></div>
        </div>

        <div class="menu-label">MENU UTAMA</div>
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="layout-dashboard"></i></span><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="package"></i></span><span>Data Produk</span>
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="tags"></i></span><span>Kategori</span>
            </a>
            <a href="{{ route('admin.stok.index') }}" class="{{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="warehouse"></i></span><span>Stok Barang</span>
            </a>
            <a href="#"><span class="nav-icon"><i data-lucide="receipt-text"></i></span><span>Data Transaksi</span></a>
            <a href="#"><span class="nav-icon"><i data-lucide="shopping-bag"></i></span><span>Pesanan Online</span></a>
            <a href="#"><span class="nav-icon"><i data-lucide="chart-no-axes-combined"></i></span><span>Laporan</span></a>
            <a href="#"><span class="nav-icon"><i data-lucide="users"></i></span><span>Kelola Pengguna</span></a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button"><i data-lucide="log-out"></i>Keluar dari Sistem</button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">
        <header class="topbar">
            <div class="page-heading">
                <button class="mobile-menu" id="menuButton" aria-label="Buka menu"><i data-lucide="menu"></i></button>
                <div>
                    <h1>Manajemen Stok Barang</h1>
                    <p>Pantau persediaan dan catat barang masuk Endeisme.</p>
                </div>
            </div>
            <div class="profile">
                <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}</div>
                <div class="profile-info">
                    <strong>{{ auth()->user()->nama ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success"><i data-lucide="circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i data-lucide="circle-alert"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error validation-errors">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="section">
            <div class="section-header">
                <div><h3>Ringkasan Persediaan</h3><p>Informasi jumlah varian dan kondisi stok barang saat ini.</p></div>
            </div>
            <div class="stats">
                <div class="stat-card">
                    <div><div class="stat-label">Total Varian</div><div class="stat-number">{{ number_format($totalVarian, 0, ',', '.') }}</div><div class="stat-description">Varian produk terdaftar</div></div>
                    <div class="stat-icon"><i data-lucide="layers-3"></i></div>
                </div>
                <div class="stat-card">
                    <div><div class="stat-label">Total Stok Tersedia</div><div class="stat-number">{{ number_format($totalStok, 0, ',', '.') }}</div><div class="stat-description">Akumulasi seluruh stok varian</div></div>
                    <div class="stat-icon green"><i data-lucide="boxes"></i></div>
                </div>
                <div class="stat-card">
                    <div><div class="stat-label">Stok Menipis</div><div class="stat-number">{{ number_format($stokMenipis, 0, ',', '.') }}</div><div class="stat-description">Varian dengan stok 1 sampai 5</div></div>
                    <div class="stat-icon orange"><i data-lucide="alert-triangle"></i></div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <div><h3>Daftar Stok Barang</h3><p>Lihat stok berdasarkan produk, desain, warna, dan ukuran.</p></div>
            </div>

            <div class="content-card">
                <div class="content-toolbar">
                    <div><h3>Data Persediaan</h3><p>Jumlah stok diambil dari data varian produk.</p></div>
                    <button type="button" class="btn btn-primary" onclick="bukaModalStok()"><i data-lucide="plus"></i> Catat Stok Masuk</button>
                </div>

                <form action="{{ route('admin.stok.index') }}" method="GET" class="search-form">
                    <input type="text" name="cari" class="search-input" value="{{ $kataKunci }}" placeholder="Cari nama produk, desain, warna, atau ukuran...">
                    <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
                    @if($kataKunci)<a href="{{ route('admin.stok.index') }}" class="btn btn-light">Reset</a>@endif
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th width="55">NO.</th>
                                <th>NAMA PRODUK</th>
                                <th>DESAIN</th>
                                <th>WARNA</th>
                                <th>UKURAN</th>
                                <th>STOK</th>
                                <th>STATUS STOK</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($varian as $index => $item)
                                <tr>
                                    <td>{{ $varian->firstItem() + $index }}</td>
                                    <td>
                                        <span class="product-name">{{ $item->produk->nama_produk ?? 'Produk tidak ditemukan' }}</span>
                                        @if($item->kode_varian)<span class="sub-text">Kode: {{ $item->kode_varian }}</span>@endif
                                    </td>
                                    <td>{{ $item->desain ?: '-' }}</td>
                                    <td>{{ $item->warna ?: '-' }}</td>
                                    <td>{{ $item->ukuran ?: '-' }}</td>
                                    <td><span class="stock-number">{{ number_format($item->stok, 0, ',', '.') }}</span></td>
                                    <td>
                                        @if((int) $item->stok <= 0)
                                            <span class="stock-badge stock-empty">Habis</span>
                                        @elseif((int) $item->stok <= 5)
                                            <span class="stock-badge stock-low">Menipis</span>
                                        @else
                                            <span class="stock-badge stock-safe">Tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7"><div class="empty-state"><i data-lucide="package-open"></i><p>Belum ada data stok yang ditemukan.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">{{ $varian->links() }}</div>
            </div>
        </section>

        <footer class="footer">
            <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
            <span>Admin Management System</span>
        </footer>
    </main>

    <!-- MODAL CATAT STOK MASUK -->
    <div class="modal" id="modalStok">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Catat Stok Masuk</h2>
                <button type="button" class="modal-close" onclick="tutupModalStok()">&times;</button>
            </div>
            <form action="{{ route('admin.stok.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="idVarian">Pilih Varian Produk <span style="color:#b42332">*</span></label>
                    <select name="id_varian" id="idVarian" class="form-control" required>
                        <option value="">-- Pilih produk / varian --</option>
                        @foreach($daftarVarian as $varian)
                            <option value="{{ $varian->id_varian }}" {{ old('id_varian') == $varian->id_varian ? 'selected' : '' }}>
                                {{ $varian->produk->nama_produk ?? 'Produk' }} - {{ $varian->desain ?: 'Tanpa desain' }} / {{ $varian->warna ?: 'Tanpa warna' }} / {{ $varian->ukuran ?: 'Tanpa ukuran' }} (Stok: {{ $varian->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah">Jumlah Stok Masuk <span style="color:#b42332">*</span></label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" value="{{ old('jumlah') }}" placeholder="Masukkan jumlah barang" required>
                    <p class="form-hint">Jumlah ini akan ditambahkan ke stok varian yang dipilih.</p>
                </div>
                <div class="form-group">
                    <label for="tanggalMasuk">Tanggal Masuk <span style="color:#b42332">*</span></label>
                    <input type="date" name="tanggal_masuk" id="tanggalMasuk" class="form-control" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Stok tambahan dari pemasok...">{{ old('keterangan') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-light" onclick="tutupModalStok()">Batal</button>
                    <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Simpan Stok Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const modalStok = document.getElementById('modalStok');
        function bukaModalStok() { modalStok.classList.add('show'); }
        function tutupModalStok() { modalStok.classList.remove('show'); }
        modalStok.addEventListener('click', function(event) {
            if (event.target === modalStok) tutupModalStok();
        });

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuButton = document.getElementById('menuButton');
        function openSidebar() { sidebar.classList.add('show'); overlay.classList.add('show'); }
        function closeSidebar() { sidebar.classList.remove('show'); overlay.classList.remove('show'); }
        menuButton.addEventListener('click', openSidebar);
        overlay.addEventListener('click', closeSidebar);
        window.addEventListener('resize', function() {
            if (window.innerWidth > 700) closeSidebar();
        });

        @if($errors->any())
            bukaModalStok();
        @endif
    </script>
</body>
</html>
