<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan — Endeisme Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
            .print-shadow-none { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-[#f7f7f8] text-[#292929] antialiased">
    <div class="min-h-screen flex flex-col">
        {{-- Header Bar --}}
        <header class="bg-[#202020] text-white border-b border-white/10 no-print">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#b42332] flex items-center justify-center font-extrabold text-sm">E</span>
                    <div>
                        <div class="font-extrabold text-sm tracking-wider">ENDEISME ADMIN</div>
                        <div class="text-[11px] text-stone-400">Modul Laporan Penjualan &amp; Stok</div>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 text-xs font-bold">
                    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.transaksi.index') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition">
                        Transaksi
                    </a>
                    <a href="{{ route('admin.stok.index') }}" class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition">
                        Stok Barang
                    </a>
                </div>
            </div>
        </header>

        {{-- Konten Utama --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            {{-- Judul & Tombol Cetak --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#202020]">Laporan Operasional</h1>
                    <p class="text-xs sm:text-sm text-[#858585] mt-0.5">
                        Rekap transaksi penjualan dan riwayat stok masuk periode {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} – {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}.
                    </p>
                </div>

                <button type="button"
                        onclick="window.print()"
                        class="no-print inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#b42332] hover:bg-[#941b28] text-white text-xs font-bold shadow-sm transition">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>

            {{-- Form Filter --}}
            <form method="GET" action="{{ route('admin.laporan.index') }}"
                  class="no-print bg-white rounded-2xl border border-[#eeeeef] p-4 sm:p-5 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="dari" class="block text-xs font-bold text-[#292929] mb-1.5">Dari Tanggal</label>
                    <input type="date" id="dari" name="dari" value="{{ $dari }}"
                           class="w-full rounded-xl border border-[#e2e2e6] px-3.5 py-2 text-xs focus:outline-none focus:border-[#b42332]">
                </div>

                <div>
                    <label for="sampai" class="block text-xs font-bold text-[#292929] mb-1.5">Sampai Tanggal</label>
                    <input type="date" id="sampai" name="sampai" value="{{ $sampai }}"
                           class="w-full rounded-xl border border-[#e2e2e6] px-3.5 py-2 text-xs focus:outline-none focus:border-[#b42332]">
                </div>

                <div>
                    <label for="metode" class="block text-xs font-bold text-[#292929] mb-1.5">Metode Pembayaran</label>
                    <select id="metode" name="metode"
                            class="w-full rounded-xl border border-[#e2e2e6] px-3.5 py-2 text-xs bg-white focus:outline-none focus:border-[#b42332]">
                        <option value="">Semua Metode</option>
                        @foreach($metodeList as $itemMetode)
                            <option value="{{ $itemMetode }}" {{ $metode === $itemMetode ? 'selected' : '' }}>
                                {{ strtoupper($itemMetode) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('admin.laporan.index') }}"
                       class="px-3.5 py-2 rounded-xl border border-[#e2e2e6] hover:bg-[#f7f7f8] text-xs font-bold text-[#292929] transition">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Ringkasan Angka --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-[#eeeeef] p-5 shadow-sm print-shadow-none">
                    <div class="text-xs font-bold text-[#858585]">Total Pendapatan Bersih</div>
                    <div class="text-xl font-extrabold text-[#b42332] mt-1.5">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#eeeeef] p-5 shadow-sm print-shadow-none">
                    <div class="text-xs font-bold text-[#858585]">Jumlah Transaksi</div>
                    <div class="text-xl font-extrabold text-[#202020] mt-1.5">
                        {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#eeeeef] p-5 shadow-sm print-shadow-none">
                    <div class="text-xs font-bold text-[#858585]">Total Diskon Diberikan</div>
                    <div class="text-xl font-extrabold text-[#202020] mt-1.5">
                        Rp {{ number_format($totalDiskon, 0, ',', '.') }}
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#eeeeef] p-5 shadow-sm print-shadow-none">
                    <div class="text-xs font-bold text-[#858585]">Total Stok Masuk</div>
                    <div class="text-xl font-extrabold text-[#202020] mt-1.5">
                        {{ number_format($totalStokMasuk, 0, ',', '.') }} unit
                    </div>
                </div>
            </div>

            {{-- Tabel Laporan Transaksi --}}
            <div class="bg-white rounded-2xl border border-[#eeeeef] shadow-sm print-shadow-none overflow-hidden">
                <div class="px-5 py-4 border-b border-[#eeeeef] flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-[#202020]">Laporan Penjualan / Transaksi</h2>
                    <span class="text-xs text-[#858585]">{{ $transaksi->count() }} data</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#f7f7f8] text-[#858585] uppercase text-[11px] border-b border-[#eeeeef]">
                                <th class="py-3 px-4 font-bold">No</th>
                                <th class="py-3 px-4 font-bold">Kode Transaksi</th>
                                <th class="py-3 px-4 font-bold">Tanggal</th>
                                <th class="py-3 px-4 font-bold">Metode</th>
                                <th class="py-3 px-4 font-bold text-right">Subtotal</th>
                                <th class="py-3 px-4 font-bold text-right">Diskon</th>
                                <th class="py-3 px-4 font-bold text-right">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eeeeef]">
                            @forelse($transaksi as $i => $row)
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="py-3 px-4">{{ $i + 1 }}</td>
                                    <td class="py-3 px-4 font-bold text-[#202020]">{{ $row->kode_transaksi }}</td>
                                    <td class="py-3 px-4 text-[#858585]">
                                        {{ $row->tanggal_transaksi ? \Carbon\Carbon::parse($row->tanggal_transaksi)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 uppercase font-medium">{{ $row->metode_pembayaran ?: '-' }}</td>
                                    <td class="py-3 px-4 text-right">Rp {{ number_format((float) $row->total_harga, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right">Rp {{ number_format((float) $row->diskon, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right font-bold text-[#202020]">Rp {{ number_format((float) $row->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 px-4 text-center text-[#858585]">
                                        Belum ada data transaksi pada rentang tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabel Laporan Stok Masuk --}}
            <div class="bg-white rounded-2xl border border-[#eeeeef] shadow-sm print-shadow-none overflow-hidden">
                <div class="px-5 py-4 border-b border-[#eeeeef] flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-[#202020]">Laporan Stok Masuk</h2>
                    <span class="text-xs text-[#858585]">{{ $stokMasuk->count() }} catatan</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#f7f7f8] text-[#858585] uppercase text-[11px] border-b border-[#eeeeef]">
                                <th class="py-3 px-4 font-bold">No</th>
                                <th class="py-3 px-4 font-bold">Tanggal Masuk</th>
                                <th class="py-3 px-4 font-bold">Produk / Varian</th>
                                <th class="py-3 px-4 font-bold text-right">Jumlah</th>
                                <th class="py-3 px-4 font-bold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eeeeef]">
                            @forelse($stokMasuk as $i => $stok)
                                <tr class="hover:bg-[#fafafa]">
                                    <td class="py-3 px-4">{{ $i + 1 }}</td>
                                    <td class="py-3 px-4 text-[#858585]">
                                        {{ $stok->tanggal_masuk ? \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-[#202020]">
                                        {{ $stok->nama_produk ?? ('Varian #' . $stok->id_varian) }}
                                        @if($stok->warna || $stok->ukuran)
                                            <span class="font-normal text-[#858585]">
                                                ({{ collect([$stok->warna, $stok->ukuran])->filter()->implode(' / ') }})
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-[#b42332]">+{{ number_format((int) $stok->jumlah, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-[#858585]">{{ $stok->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 px-4 text-center text-[#858585]">
                                        Belum ada riwayat stok masuk pada rentang tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>