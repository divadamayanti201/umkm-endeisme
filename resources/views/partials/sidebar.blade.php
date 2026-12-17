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

        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="layout-dashboard"></i>
            </span>
            <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.produk.index') ? route('admin.produk.index') : '#' }}"
           class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="package"></i>
            </span>
            <span>Data Produk</span>
        </a>

        <a href="{{ Route::has('admin.kategori.index') ? route('admin.kategori.index') : '#' }}"
           class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="tags"></i>
            </span>
            <span>Kategori</span>
        </a>

        <a href="{{ Route::has('admin.stok.index') ? route('admin.stok.index') : '#' }}"
           class="{{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="boxes"></i>
            </span>
            <span>Stok Barang</span>
        </a>

        <a href="{{ Route::has('admin.transaksi.index') ? route('admin.transaksi.index') : '#' }}"
           class="{{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="receipt-text"></i>
            </span>
            <span>Data Transaksi</span>
        </a>

        <a href="{{ Route::has('admin.pesanan.index') ? route('admin.pesanan.index') : '#' }}"
           class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="shopping-bag"></i>
            </span>
            <span>Pesanan Online</span>
        </a>

        <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}"
           class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="chart-no-axes-combined"></i>
            </span>
            <span>Laporan</span>
        </a>

        <a href="{{ Route::has('admin.pengguna.index') ? route('admin.pengguna.index') : '#' }}"
           class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
            <span class="nav-icon">
                <i data-lucide="users"></i>
            </span>
            <span>Kelola Pengguna</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        @if (Route::has('logout'))
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i data-lucide="log-out"></i>
                    Keluar dari Sistem
                </button>
            </form>
        @else
            <button type="button" class="logout-button" onclick="alert('Route logout belum diatur.')">
                <i data-lucide="log-out"></i>
                Keluar dari Sistem
            </button>
        @endif
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>