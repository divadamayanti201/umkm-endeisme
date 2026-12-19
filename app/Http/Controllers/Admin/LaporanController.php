<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());
        $metode = $request->input('metode');

        if (Schema::hasTable('transaksi')) {
            $transaksiQuery = DB::table('transaksi')
                ->whereBetween(DB::raw('DATE(tanggal_transaksi)'), [$dari, $sampai]);

            if (!empty($metode)) {
                $transaksiQuery->where('metode_pembayaran', $metode);
            }

            $transaksi = (clone $transaksiQuery)
                ->orderByDesc('tanggal_transaksi')
                ->get();

            $metodeList = DB::table('transaksi')
                ->whereNotNull('metode_pembayaran')
                ->where('metode_pembayaran', '!=', '')
                ->distinct()
                ->orderBy('metode_pembayaran')
                ->pluck('metode_pembayaran');
        } else {
            $transaksi = collect();
            $metodeList = collect();
        }

        $totalPendapatan = (float) $transaksi->sum('total_bayar');
        $totalDiskon = (float) $transaksi->sum('diskon');
        $jumlahTransaksi = $transaksi->count();

        if (
            Schema::hasTable('stok_masuk')
            && Schema::hasTable('varian_produk')
            && Schema::hasTable('produk')
        ) {
            $stokMasuk = DB::table('stok_masuk as sm')
                ->leftJoin('varian_produk as vp', 'sm.id_varian', '=', 'vp.id_varian')
                ->leftJoin('produk as p', 'vp.id_produk', '=', 'p.id_produk')
                ->whereBetween(DB::raw('DATE(sm.tanggal_masuk)'), [$dari, $sampai])
                ->select(
                    'sm.*',
                    'p.nama_produk',
                    'vp.code_varian',
                    'vp.warna',
                    'vp.ukuran'
                )
                ->orderByDesc('sm.tanggal_masuk')
                ->get();
        } else {
            $stokMasuk = collect();
        }

        $totalStokMasuk = (int) $stokMasuk->sum('jumlah');

        return view('admin.laporan.index', compact(
            'dari',
            'sampai',
            'metode',
            'metodeList',
            'transaksi',
            'totalPendapatan',
            'totalDiskon',
            'jumlahTransaksi',
            'stokMasuk',
            'totalStokMasuk'
        ));
    }
}