<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $productTable = Schema::hasTable('produk') ? 'produk' : 'products';
$variantTable = Schema::hasTable('varian_produk')
    ? 'varian_produk'
    : 'product_variants';

$totalProduk = Schema::hasTable($productTable)
    ? DB::table($productTable)->count()
    : 0;

$totalVarian = Schema::hasTable($variantTable)
    ? DB::table($variantTable)->count()
    : 0;

        $totalTransaksi = Schema::hasTable('transactions')
            ? DB::table('transactions')->count()
            : (Schema::hasTable('transaksi') ? DB::table('transaksi')->count() : 0);

        $pesananMenunggu = Schema::hasTable('orders')
            ? DB::table('orders')->where('status', 'pending')->count()
            : (Schema::hasTable('pesanan') ? DB::table('pesanan')->count() : 0);

        // Aktivitas transaksi
        $aktivitasTransaksi = collect();
        if (Schema::hasTable('transactions')) {
            $aktivitasTransaksi = DB::table('transactions')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'transaksi',
                        'judul' => 'Transaksi penjualan',
                        'keterangan' => 'Transaksi ' . ($item->transaction_code ?? $item->kode_transaksi ?? $item->id) .
                            ' berhasil dicatat dengan total Rp ' .
                            number_format($item->total_amount ?? $item->total_bayar ?? 0, 0, ',', '.'),
                        'waktu' => Carbon::parse($item->created_at),
                        'ikon' => 'receipt-text',
                    ];
                });
        } elseif (Schema::hasTable('transaksi')) {
            $aktivitasTransaksi = DB::table('transaksi')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'transaksi',
                        'judul' => 'Transaksi penjualan',
                        'keterangan' => 'Transaksi ' . $item->kode_transaksi .
                            ' berhasil dicatat dengan total Rp ' .
                            number_format($item->total_bayar, 0, ',', '.'),
                        'waktu' => Carbon::parse($item->created_at),
                        'ikon' => 'receipt-text',
                    ];
                });
        }

        // Aktivitas pesanan
        $aktivitasPesanan = collect();
        if (Schema::hasTable('orders')) {
            $aktivitasPesanan = DB::table('orders')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'pesanan',
                        'judul' => 'Pesanan online baru',
                        'keterangan' => 'Pesanan ' . ($item->order_code ?? $item->kode_pesanan ?? $item->id) .
                            ' dari ' . ($item->customer_name ?? $item->nama_pelanggan ?? '-') .
                            ' - Status: ' . ucfirst($item->status ?? $item->status_pesanan ?? 'pending'),
                        'waktu' => Carbon::parse($item->created_at),
                        'ikon' => 'shopping-bag',
                    ];
                });
        } elseif (Schema::hasTable('pesanan')) {
            $aktivitasPesanan = DB::table('pesanan')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'pesanan',
                        'judul' => 'Pesanan online baru',
                        'keterangan' => 'Pesanan ' . $item->kode_pesanan .
                            ' dari ' . $item->nama_pelanggan .
                            ' - Status: ' . ucfirst($item->status_pesanan),
                        'waktu' => Carbon::parse($item->created_at),
                        'ikon' => 'shopping-bag',
                    ];
                });
        }

        // Aktivitas stok masuk
        $aktivitasStok = collect();
        if (Schema::hasTable('stok_masuk')) {
            $aktivitasStok = DB::table('stok_masuk')
                ->orderByDesc('tanggal_masuk')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'stok',
                        'judul' => 'Stok barang masuk',
                        'keterangan' => 'Penambahan stok sebanyak ' .
                            $item->jumlah . ' unit. ' .
                            ($item->keterangan ?? ''),
                        'waktu' => Carbon::parse($item->tanggal_masuk),
                        'ikon' => 'package-plus',
                    ];
                });
        } elseif (Schema::hasTable('stock_movements')) {
            $aktivitasStok = DB::table('stock_movements')
                ->where('type', 'masuk')
                ->orderByDesc('created_at')
                ->limit(6)
                ->get()
                ->map(function ($item) {
                    return [
                        'jenis' => 'stok',
                        'judul' => 'Stok barang masuk',
                        'keterangan' => 'Penambahan stok sebanyak ' .
                            $item->quantity . ' unit. ' .
                            ($item->note ?? ''),
                        'waktu' => Carbon::parse($item->created_at),
                        'ikon' => 'package-plus',
                    ];
                });
        }

        // Gabungkan seluruh aktivitas
        $aktivitasTerbaru = $aktivitasTransaksi
            ->concat($aktivitasPesanan)
            ->concat($aktivitasStok)
            ->sortByDesc('waktu')
            ->take(6)
            ->values();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalVarian',
            'totalTransaksi',
            'pesananMenunggu',
            'aktivitasTerbaru'
        ));
    }
}