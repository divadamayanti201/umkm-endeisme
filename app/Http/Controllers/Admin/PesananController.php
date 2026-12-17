<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $kataKunci = trim((string) $request->input('cari', ''));
        $status = trim((string) $request->input('status', ''));

        // Sesuaikan nama tabel jika di database sudah ada tabel pesanan (misalnya: pesanan / orders)
        $namaTabel = Schema::hasTable('pesanan')
            ? 'pesanan'
            : (Schema::hasTable('orders') ? 'orders' : null);

        if (!$namaTabel) {
            $pesanan = new \Illuminate\Pagination\LengthAwarePaginator(
                collect(),
                0,
                10,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('admin.pesanan.index', [
                'pesanan' => $pesanan,
                'kataKunci' => $kataKunci,
                'status' => $status,
                'totalPesanan' => 0,
                'pesananPending' => 0,
                'pesananSelesai' => 0,
            ]);
        }

        $query = DB::table($namaTabel);

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci, $namaTabel) {
                foreach (['kode_pesanan', 'kode_order', 'nama_pelanggan', 'customer_name'] as $kolom) {
                    if (Schema::hasColumn($namaTabel, $kolom)) {
                        $q->orWhere($kolom, 'like', "%{$kataKunci}%");
                    }
                }
            });
        }

        if ($status !== '' && Schema::hasColumn($namaTabel, 'status')) {
            $query->where('status', $status);
        }

        $totalPesanan = DB::table($namaTabel)->count();
        $pesananPending = Schema::hasColumn($namaTabel, 'status')
            ? DB::table($namaTabel)->whereIn('status', ['pending', 'menunggu', 'diproses'])->count()
            : 0;
        $pesananSelesai = Schema::hasColumn($namaTabel, 'status')
            ? DB::table($namaTabel)->whereIn('status', ['selesai', 'completed', 'dikirim'])->count()
            : 0;

        $pesanan = $query->orderByDesc(
            Schema::hasColumn($namaTabel, 'created_at') ? 'created_at' : (
                Schema::hasColumn($namaTabel, 'id') ? 'id' : DB::raw('1')
            )
        )->paginate(10)->withQueryString();

        return view('admin.pesanan.index', compact(
            'pesanan',
            'kataKunci',
            'status',
            'totalPesanan',
            'pesananPending',
            'pesananSelesai'
        ));
    }
}