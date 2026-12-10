<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori | Endeisme</title>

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

        button, a, input, textarea { font: inherit; }
        a { text-decoration: none; }

        /* SIDEBAR - mengikuti dashboard */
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

        .nav-menu { display: flex; flex-direction: column; gap: 5px; }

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

        .nav-menu a:hover { background: #303030; color: white; }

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

        .nav-icon svg { width: 18px; height: 18px; stroke-width: 1.8; }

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

        /* MAIN DAN HEADER - mengikuti dashboard */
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

        .page-heading { display: flex; align-items: center; gap: 13px; }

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

        .profile-info strong { display: block; font-size: 12px; }
        .profile-info span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* KONTEN KATEGORI */
        .section { margin-bottom: 30px; }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
            margin-bottom: 16px;
        }

        .section-header h3 { font-size: 16px; font-weight: 800; }

        .section-header p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-label { color: #777; font-size: 11px; font-weight: 600; }
        .stat-number {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-top: 9px;
        }

        .stat-description { color: #999; font-size: 10px; margin-top: 4px; }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--red-light);
            color: var(--red);
        }

        .stat-icon svg { width: 21px; height: 21px; stroke-width: 1.8; }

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
            margin-bottom: 20px;
        }

        .content-toolbar h3 { font-size: 15px; font-weight: 800; }
        .content-toolbar p { color: var(--muted); font-size: 11px; margin-top: 5px; }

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
        }

        .btn svg { width: 15px; height: 15px; }
        .btn-primary { background: var(--red); color: white; }
        .btn-primary:hover { background: var(--red-dark); }

        .btn-light {
            background: #f2f2f3;
            color: #555;
        }

        .btn-edit { background: #fff5e9; color: #c47a20; padding: 8px 10px; }
        .btn-delete { background: #fff0f1; color: var(--red); padding: 8px 10px; }

        .search-form {
            display: flex;
            gap: 9px;
            margin-bottom: 18px;
        }

        .search-input {
            width: 300px;
            max-width: 100%;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-size: 11px;
            color: var(--text);
            background: white;
        }

        .search-input:focus,
        .form-control:focus { border-color: var(--red); }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 650px; }

        th {
            text-align: left;
            padding: 13px 14px;
            background: #fafafa;
            color: #777;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }
        .category-name { font-weight: 700; color: var(--text); }

        .product-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 6px;
            background: var(--red-light);
            color: var(--red);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .action-group { display: flex; align-items: center; gap: 7px; }
        .action-group form { display: inline-flex; }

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

        .alert {
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-success { background: #eaf7ef; color: #267849; }
        .alert-error { background: #fff0f1; color: #a51f2c; }

        .pagination { margin-top: 20px; font-size: 11px; }
        .pagination nav p { font-size: 11px; }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 200;
            background: rgba(0,0,0,.48);
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .modal.show { display: flex; }

        .modal-box {
            width: 100%;
            max-width: 470px;
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 21px;
        }

        .modal-header h2 { font-size: 16px; font-weight: 800; }

        .modal-close {
            border: 0;
            background: transparent;
            color: #888;
            font-size: 23px;
            cursor: pointer;
        }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            border: 1px solid #e5e5e6;
            border-radius: 8px;
            padding: 11px 12px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            color: var(--text);
        }

        textarea.form-control { min-height: 100px; resize: vertical; }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 21px;
        }

        .validation-errors { margin-bottom: 16px; }
        .validation-errors div { margin: 2px 0; }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .main { padding: 27px 24px; }
        }

        @media(max-width: 700px) {
            .sidebar { transform: translateX(-100%); width: 270px; }
            .sidebar.show { transform: translateX(0); }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 90;
            }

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
            .content-toolbar { align-items: flex-start; flex-direction: column; }
            .search-form { flex-wrap: wrap; }
            .search-input { width: 100%; }
            .section-header { align-items: flex-start; }
            .stat-card { padding: 17px; }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR: struktur dan desain sama dengan dashboard -->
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
                <span class="nav-icon"><i data-lucide="layout-dashboard"></i></span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.produk.index') }}"
               class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="package"></i></span>
                <span>Data Produk</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span class="nav-icon"><i data-lucide="tags"></i></span>
                <span>Kategori</span>
            </a>

            <a href="#">
                <span class="nav-icon"><i data-lucide="warehouse"></i></span>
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

    <main class="main">
        <!-- HEADER: gaya sama dengan dashboard -->
        <header class="topbar">
            <div class="page-heading">
                <button class="mobile-menu" id="menuButton" aria-label="Buka menu">
                    <i data-lucide="menu"></i>
                </button>

                <div>
                    <h1>Manajemen Kategori</h1>
                    <p>Kelola dan atur kategori produk Endeisme.</p>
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
                    <h3>Ringkasan Kategori</h3>
                    <p>Informasi jumlah kategori yang terdaftar dalam sistem.</p>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Kategori</div>
                    <div class="stat-number">{{ number_format($totalKategori, 0, ',', '.') }}</div>
                    <div class="stat-description">Kategori produk terdaftar</div>
                </div>
                <div class="stat-icon">
                    <i data-lucide="tags"></i>
                </div>
            </div>
        </section>

        <!-- DAFTAR KATEGORI -->
        <section class="section">
            <div class="section-header">
                <div>
                    <h3>Daftar Kategori</h3>
                    <p>Kelola nama dan deskripsi kategori produk Endeisme.</p>
                </div>
            </div>

            <div class="content-card">
                <div class="content-toolbar">
                    <div>
                        <h3>Data Kategori</h3>
                        <p>Daftar kategori yang tersimpan di database.</p>
                    </div>

                    <button type="button" class="btn btn-primary" onclick="bukaTambah()">
                        <i data-lucide="plus"></i>
                        Tambah Kategori
                    </button>
                </div>

                <form action="{{ route('admin.kategori.index') }}" method="GET" class="search-form">
                    <input
                        type="text"
                        name="cari"
                        class="search-input"
                        value="{{ $kataKunci }}"
                        placeholder="Cari nama kategori..."
                    >

                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="search"></i>
                        Cari
                    </button>

                    @if($kataKunci)
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light">Reset</a>
                    @endif
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th width="65">NO.</th>
                                <th>NAMA KATEGORI</th>
                                <th>DESKRIPSI</th>
                                <th>JUMLAH PRODUK</th>
                                <th width="125">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($kategori as $index => $item)
                                <tr>
                                    <td>{{ $kategori->firstItem() + $index }}</td>
                                    <td class="category-name">{{ $item->nama_kategori }}</td>
                                    <td>{{ $item->deskripsi ?: 'Belum ada deskripsi' }}</td>
                                    <td>
                                        <span class="product-badge">
                                            {{ $item->jumlah_produk }} Produk
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn btn-edit"
                                                title="Edit kategori"
                                                onclick="bukaEdit(
                                                    {{ $item->id_kategori }},
                                                    {{ Js::from($item->nama_kategori) }},
                                                    {{ Js::from($item->deskripsi ?? '') }}
                                                )"
                                            >
                                                <i data-lucide="pencil"></i>
                                            </button>

                                            <form
                                                action="{{ route('admin.kategori.destroy', $item->id_kategori) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete" title="Hapus kategori">
                                                    <i data-lucide="trash-2"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i data-lucide="folder-open"></i>
                                            <p>Belum ada kategori yang ditemukan.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $kategori->links() }}
                </div>
            </div>
        </section>

        <footer style="border-top:1px solid #e9e9e9;padding-top:18px;margin-top:38px;color:#999;font-size:10px;display:flex;justify-content:space-between;gap:12px;">
            <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
            <span>Admin Management System</span>
        </footer>
    </main>

    <!-- MODAL TAMBAH -->
    <div class="modal" id="modalTambah">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Tambah Kategori</h2>
                <button type="button" class="modal-close" onclick="tutupModal('modalTambah')">&times;</button>
            </div>

            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="namaKategori">Nama Kategori <span style="color:#b42332">*</span></label>
                    <input
                        type="text"
                        id="namaKategori"
                        name="nama_kategori"
                        class="form-control"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Pakaian, Tas, Aksesori"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="deskripsiKategori">Deskripsi</label>
                    <textarea
                        id="deskripsiKategori"
                        name="deskripsi"
                        class="form-control"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-light" onclick="tutupModal('modalTambah')">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i>
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div class="modal" id="modalEdit">
        <div class="modal-box">
            <div class="modal-header">
                <h2>Edit Kategori</h2>
                <button type="button" class="modal-close" onclick="tutupModal('modalEdit')">&times;</button>
            </div>

            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="editNama">Nama Kategori <span style="color:#b42332">*</span></label>
                    <input
                        type="text"
                        id="editNama"
                        name="nama_kategori"
                        class="form-control"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="editDeskripsi">Deskripsi</label>
                    <textarea
                        id="editDeskripsi"
                        name="deskripsi"
                        class="form-control"
                        placeholder="Masukkan deskripsi kategori..."
                    ></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-light" onclick="tutupModal('modalEdit')">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function bukaTambah() {
            document.getElementById('modalTambah').classList.add('show');
        }

        function bukaEdit(id, nama, deskripsi) {
            document.getElementById('editNama').value = nama;
            document.getElementById('editDeskripsi').value = deskripsi;
            document.getElementById('formEdit').action = "{{ url('/admin/kategori') }}/" + id;
            document.getElementById('modalEdit').classList.add('show');
        }

        function tutupModal(id) {
            document.getElementById(id).classList.remove('show');
        }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.classList.remove('show');
                }
            });
        });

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

        window.addEventListener('resize', function() {
            if (window.innerWidth > 700) closeSidebar();
        });
    </script>

</body>
</html>
