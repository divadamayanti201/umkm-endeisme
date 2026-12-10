<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = DB::table('produk')->count();

        $totalVarian = DB::table('varian_produk')->count();

        $totalTransaksi = DB::table('transaksi')->count();

        $pesananMenunggu = DB::table('pesanan')
            ->where('status_pesanan', 'menunggu')
            ->count();

        // Aktivitas transaksi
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

        // Aktivitas pesanan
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

        // Aktivitas stok masuk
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
