<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransaksiController extends Controller
{
    private function resolveUserNameColumn(): ?string
    {
        if (!Schema::hasTable('users')) {
            return null;
        }
        if (Schema::hasColumn('users', 'name')) {
            return 'users.name';
        }
        if (Schema::hasColumn('users', 'nama')) {
            return 'users.nama';
        }

        return null;
    }

    public function index(Request $request)
    {
        $hasTransaksi = Schema::hasTable('transaksi');
        $hasDetail = Schema::hasTable('detail_transaksi');

        $kataKunci = trim((string) $request->input('cari', ''));
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalAkhir = $request->input('tanggal_akhir');
        $metode = $request->input('metode');

        if (!$hasTransaksi) {
            $transaksi = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                10,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('admin.transaksi.index', [
                'totalTransaksi' => 0,
                'totalPendapatan' => 0,
                'transaksiHariIni' => 0,
                'transaksi' => $transaksi,
                'kataKunci' => $kataKunci,
                'tanggalMulai' => $tanggalMulai,
                'tanggalAkhir' => $tanggalAkhir,
                'metode' => $metode,
            ]);
        }

        $totalTransaksi = DB::table('transaksi')->count();
        $totalPendapatan = DB::table('transaksi')->sum('total_bayar');
        $transaksiHariIni = DB::table('transaksi')
            ->whereDate('tanggal_transaksi', today())
            ->count();

        $userNameCol = $this->resolveUserNameColumn();

        $query = DB::table('transaksi');

        if ($userNameCol) {
            $query->leftJoin('users', 'transaksi.id_user', '=', 'users.id_user')
                ->select('transaksi.*', DB::raw("{$userNameCol} as nama_kasir"));
        } else {
            $query->select('transaksi.*', DB::raw("'-' as nama_kasir"));
        }

        if ($hasDetail) {
            $query->selectSub(function ($sub) {
                $sub->from('detail_transaksi')
                    ->selectRaw('COALESCE(SUM(jumlah), 0)')
                    ->whereColumn('detail_transaksi.id_transaksi', 'transaksi.id_transaksi');
            }, 'total_item');
        } else {
            $query->selectRaw('0 as total_item');
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci, $userNameCol, $hasDetail) {
                $q->where('transaksi.kode_transaksi', 'like', "%{$kataKunci}%");

                if ($userNameCol) {
                    $q->orWhere($userNameCol, 'like', "%{$kataKunci}%");
                }

                if ($hasDetail) {
                    $q->orWhereExists(function ($sub) use ($kataKunci) {
                        $sub->select(DB::raw(1))
                            ->from('detail_transaksi')
                            ->whereColumn('detail_transaksi.id_transaksi', 'transaksi.id_transaksi')
                            ->where('detail_transaksi.nama_produk', 'like', "%{$kataKunci}%");
                    });
                }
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

        $transaksi->getCollection()->transform(function ($item) {
            $item->id_transaksi = $item->id_transaksi ?? ($item->id ?? null);
            $item->nama_kasir = $item->nama_kasir ?: '-';
            $item->total_harga = (float) ($item->total_harga ?? 0);
            $item->diskon = (float) ($item->diskon ?? 0);
            $item->total_bayar = (float) ($item->total_bayar ?? 0);
            $item->uang_diterima = (float) ($item->uang_diterima ?? 0);
            $item->kembalian = (float) ($item->kembalian ?? 0);
            $item->total_item = (int) ($item->total_item ?? 0);
            return $item;
        });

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