<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $totalTransaksi = DB::table('transaksi')->count();

        $totalPendapatan = DB::table('transaksi')->sum('total_bayar');

        $transaksiHariIni = DB::table('transaksi')
            ->whereDate('tanggal_transaksi', today())
            ->count();

        $kataKunci = $request->input('cari');
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalAkhir = $request->input('tanggal_akhir');
        $metode = $request->input('metode');

        $query = DB::table('transaksi')
            ->leftJoin('users', 'transaksi.id_user', '=', 'users.id_user')
            ->select('transaksi.*', 'users.nama as nama_kasir');

        if ($kataKunci) {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('transaksi.kode_transaksi', 'like', "%{$kataKunci}%")
                    ->orWhere('users.nama', 'like', "%{$kataKunci}%");
            });
        }

        if ($tanggalMulai) {
            $query->whereDate('transaksi.tanggal_transaksi', '>=', $tanggalMulai);
        }

        if ($tanggalAkhir) {
            $query->whereDate('transaksi.tanggal_transaksi', '<=', $tanggalAkhir);
        }

        if (in_array($metode, ['tunai', 'transfer', 'qris'], true)) {
            $query->where('transaksi.metode_pembayaran', $metode);
        }

        $transaksi = $query
            ->orderByDesc('transaksi.tanggal_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact(
            'totalTransaksi',
            'totalPendapatan',
            'transaksiHariIni',
            'transaksi',
            'kataKunci',
            'tanggalMulai',
            'tanggalAkhir',
            'metode'
        ));
    }
}
