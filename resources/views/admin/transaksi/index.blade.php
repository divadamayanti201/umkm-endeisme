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
        *{box-sizing:border-box}
        body{margin:0;background:#f7f7f8;color:#242424;font-family:'DM Sans',sans-serif}
        a{text-decoration:none;color:inherit}
        button,input,select{font:inherit}
        .layout{min-height:100vh}
        .sidebar{width:260px;background:#202020;color:#fff;position:fixed;inset:0 auto 0 0;padding:25px 17px;z-index:20;display:flex;flex-direction:column}
        .brand{display:flex;align-items:center;gap:12px;padding:0 10px 27px;border-bottom:1px solid #393939}
        .brand img{width:43px;height:43px;object-fit:contain;background:#fff;border-radius:8px;padding:4px}
        .brand strong{font-size:17px;letter-spacing:.5px}.brand small{display:block;color:#aaa;font-size:11px;margin-top:3px}
        .menu-title{font-size:10px;color:#888;letter-spacing:1.5px;font-weight:700;padding:25px 12px 10px}
        .menu{display:grid;gap:5px}
        .menu a{display:flex;align-items:center;gap:12px;padding:12px 13px;border-radius:7px;color:#c9c9c9;font-size:13px;font-weight:500;transition:.2s}
        .menu a:hover{background:#303030;color:#fff}
        .menu a.active{background:#b42332;color:#fff;font-weight:700}
        .menu .ico{width:19px;text-align:center;font-size:16px}
        .sidebar-bottom{margin-top:auto;border-top:1px solid #393939;padding-top:15px}
        .logout{width:100%;border:0;background:transparent;color:#ddd;text-align:left;padding:12px 13px;cursor:pointer;font-size:13px}
        .main{margin-left:260px;padding:30px 34px 40px;min-height:100vh}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;gap:15px}
        .eyebrow{font-size:11px;color:#999;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;margin-bottom:6px}
        h1{font-size:25px;margin:0;font-weight:800;letter-spacing:-.5px}
        .subtitle{font-size:13px;color:#888;margin-top:6px}
        .profile{display:flex;align-items:center;gap:10px;background:#fff;padding:8px 13px;border:1px solid #eee;border-radius:9px}
        .avatar{width:34px;height:34px;border-radius:50%;background:#f8e8ea;color:#b42332;display:grid;place-items:center;font-weight:800}
        .profile strong{font-size:12px;display:block}.profile small{font-size:10px;color:#999}
        .alert{padding:12px 15px;border-radius:8px;background:#eaf7ef;color:#247344;font-size:13px;margin-bottom:18px}
        .stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:22px}
        .stat{background:#fff;border:1px solid #ededed;border-radius:10px;padding:19px 20px;box-shadow:0 2px 8px #15151505}
        .stat-label{font-size:12px;color:#888;font-weight:600}.stat-value{font-size:25px;font-weight:800;margin-top:9px;letter-spacing:-.5px}.stat-note{font-size:11px;color:#aaa;margin-top:5px}
        .stat-icon{float:right;width:37px;height:37px;border-radius:9px;background:#fae9eb;color:#b42332;display:grid;place-items:center;font-size:17px}
        .panel{background:#fff;border:1px solid #ededed;border-radius:10px;padding:21px;box-shadow:0 2px 8px #15151505}
        .panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:15px;margin-bottom:18px}
        .panel-head h2{font-size:16px;margin:0;font-weight:800}.panel-head p{font-size:12px;color:#999;margin:5px 0 0}
        .filter-form{display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-bottom:17px}
        .field{height:39px;border:1px solid #e5e5e5;border-radius:7px;padding:0 11px;background:#fff;color:#555;font-size:12px;outline:none}
        .field:focus{border-color:#b42332}.search{min-width:220px;flex:1}
        .btn{height:39px;padding:0 15px;border:0;border-radius:7px;background:#b42332;color:#fff;font-size:12px;font-weight:700;cursor:pointer}
        .btn-light{background:#f3f3f3;color:#555}
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:850px}
        th{text-align:left;background:#fafafa;color:#888;font-size:10px;letter-spacing:.7px;padding:13px 12px;font-weight:800;border-top:1px solid #eee;border-bottom:1px solid #eee}
        td{padding:14px 12px;border-bottom:1px solid #f0f0f0;font-size:12px;color:#555;vertical-align:middle}
        tbody tr:hover{background:#fdfbfb}
        .code{font-weight:800;color:#282828}.date{font-size:11px;color:#999;margin-top:4px}
        .money{font-weight:800;color:#262626;white-space:nowrap}
        .pill{display:inline-block;padding:5px 9px;border-radius:20px;font-size:10px;font-weight:700}
        .cash{background:#eaf7ef;color:#28784b}.transfer{background:#edf3ff;color:#4167a8}.qris{background:#fff2df;color:#a66b16}
        .empty{text-align:center;padding:38px 15px;color:#999;font-size:12px}
        .pagination{display:flex;justify-content:flex-end;margin-top:18px;font-size:12px}
        .pagination nav{display:flex;gap:5px;align-items:center}.pagination a,.pagination span{padding:7px 10px;border:1px solid #eee;border-radius:6px}
        .pagination [aria-current="page"] span{background:#b42332;color:#fff;border-color:#b42332}
        .footer{display:flex;justify-content:space-between;color:#aaa;font-size:10px;margin-top:25px}
        .mobile-toggle{display:none;border:0;background:#202020;color:white;border-radius:7px;padding:9px 12px}
        @media(max-width:900px){.sidebar{transform:translateX(-100%);transition:.25s}.sidebar.open{transform:translateX(0)}.main{margin-left:0;padding:23px 18px}.mobile-toggle{display:block}.topbar{align-items:flex-start}.stats{grid-template-columns:1fr 1fr}}
        @media(max-width:560px){.stats{grid-template-columns:1fr}.profile{padding:6px}.profile div:last-child{display:none}.panel{padding:14px}.panel-head{display:block}.filter-form>*{width:100%}.footer{display:block;line-height:2}}
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo-endeisme.jfif') }}" alt="Logo Endeisme">
            <div><strong>ENDEISME</strong><small>Admin Management System</small></div>
        </div>
        <div class="menu-title">MENU UTAMA</div>
        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}"><span class="ico">▦</span>Dashboard</a>
            <a href="{{ route('admin.produk.index') }}"><span class="ico">◈</span>Data Produk</a>
            <a href="{{ route('admin.kategori.index') }}"><span class="ico">▤</span>Data Kategori</a>
            <a href="{{ route('admin.stok.index') }}"><span class="ico">▣</span>Stok Barang</a>
            <a href="{{ route('admin.transaksi.index') }}" class="active"><span class="ico">▧</span>Data Transaksi</a>
            <a href="#"><span class="ico">♧</span>Data Pesanan</a>
            <a href="#"><span class="ico">▥</span>Laporan</a>
        </nav>
        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">↪ &nbsp; Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div style="display:flex;align-items:flex-start;gap:12px">
                <button class="mobile-toggle" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
                <div>
                    <div class="eyebrow">Manajemen Penjualan</div>
                    <h1>Data Transaksi</h1>
                    <div class="subtitle">Kelola dan pantau seluruh transaksi penjualan Endeisme.</div>
                </div>
            </div>
            <div class="profile">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}</div>
                <div><strong>{{ auth()->user()->nama ?? 'Administrator' }}</strong><small>Administrator</small></div>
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
                <div class="stat-value" style="font-size:21px">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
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
                <div><h2>Riwayat Transaksi</h2><p>Daftar transaksi yang dilakukan melalui sistem kasir.</p></div>
            </div>

            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="filter-form">
                <input class="field search" type="text" name="cari" value="{{ $kataKunci ?? '' }}" placeholder="Cari kode transaksi atau nama kasir...">
                <input class="field" type="date" name="tanggal_mulai" value="{{ $tanggalMulai ?? '' }}" aria-label="Tanggal mulai">
                <input class="field" type="date" name="tanggal_akhir" value="{{ $tanggalAkhir ?? '' }}" aria-label="Tanggal akhir">
                <select class="field" name="metode">
                    <option value="">Semua pembayaran</option>
                    <option value="tunai" @selected(($metode ?? '') === 'tunai')>Tunai</option>
                    <option value="transfer" @selected(($metode ?? '') === 'transfer')>Transfer</option>
                    <option value="qris" @selected(($metode ?? '') === 'qris')>QRIS</option>
                </select>
                <button class="btn" type="submit">Cari Data</button>
                <a class="btn btn-light" style="display:inline-flex;align-items:center" href="{{ route('admin.transaksi.index') }}">Reset</a>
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
                        <tr><td colspan="6"><div class="empty">Belum ada data transaksi yang cocok dengan pencarian.</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">{{ $transaksi->links() }}</div>
        </section>

        <div class="footer"><span>© {{ date('Y') }} Endeisme. All rights reserved.</span><span>Admin Management System</span></div>
    </main>
</div>
</body>
</html>
