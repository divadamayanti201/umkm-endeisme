<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $daftarStatus = [
            'pending' => 'Pending',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $kataKunci = $request->input('cari');
        $status = $request->input('status');
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalAkhir = $request->input('tanggal_akhir');

        if (!Schema::hasTable('pesanan')) {
            $pesanan = new LengthAwarePaginator(
                collect(),
                0,
                10,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('admin.pesanan.index', [
                'totalPesanan' => 0,
                'pesananPending' => 0,
                'pesananSelesai' => 0,
                'pesananHariIni' => 0,
                'daftarStatus' => $daftarStatus,
                'pesanan' => $pesanan,
                'kataKunci' => $kataKunci,
                'status' => $status,
                'tanggalMulai' => $tanggalMulai,
                'tanggalAkhir' => $tanggalAkhir,
            ]);
        }

        $totalPesanan = Pesanan::count();
        $pesananPending = Pesanan::where('status_pesanan', 'pending')->count();
        $pesananSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $pesananHariIni = Pesanan::whereDate('created_at', today())->count();

        $hasDetailTable = Schema::hasTable('detail_pesanan');

        $query = $hasDetailTable
            ? Pesanan::with('detail')->withCount('detail')
            : Pesanan::query();

        if ($kataKunci) {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('kode_pesanan', 'like', "%{$kataKunci}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$kataKunci}%")
                    ->orWhere('no_hp', 'like', "%{$kataKunci}%");
            });
        }

        if (array_key_exists((string) $status, $daftarStatus)) {
            $query->where('status_pesanan', $status);
        }

        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalAkhir) {
            $query->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $pesanan = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $pesanan->getCollection()->transform(function ($item) use ($hasDetailTable) {
            $item->total_item = $hasDetailTable && $item->relationLoaded('detail')
                ? $item->detail->sum('jumlah')
                : 0;

            return $item;
        });

        return view('admin.pesanan.index', compact(
            'totalPesanan',
            'pesananPending',
            'pesananSelesai',
            'pesananHariIni',
            'daftarStatus',
            'pesanan',
            'kataKunci',
            'status',
            'tanggalMulai',
            'tanggalAkhir'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => [
                'required',
                Rule::in(['pending', 'diproses', 'selesai', 'dibatalkan']),
            ],
        ]);

        if (!Schema::hasTable('pesanan')) {
            return redirect()
                ->route('admin.pesanan.index')
                ->with('error', 'Tabel pesanan belum tersedia di database.');
        }

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
        ]);

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}