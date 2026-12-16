<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        // Ringkasan pesanan
        $totalPesanan = Pesanan::count();

        $pesananPending = Pesanan::where(
            'status_pesanan',
            'pending'
        )->count();

        $pesananSelesai = Pesanan::where(
            'status_pesanan',
            'selesai'
        )->count();

        $pesananHariIni = Pesanan::whereDate(
            'created_at',
            today()
        )->count();

        // Daftar status
        $daftarStatus = [
            'pending' => 'Pending',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        // Ambil parameter filter
        $kataKunci = $request->input('cari');
        $status = $request->input('status');
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalAkhir = $request->input('tanggal_akhir');

        // Query pesanan beserta detail produknya
        $query = Pesanan::with('detail')
            ->withCount('detail');

        // Pencarian
        if ($kataKunci) {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('kode_pesanan', 'like', "%{$kataKunci}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$kataKunci}%")
                    ->orWhere('no_hp', 'like', "%{$kataKunci}%");
            });
        }

        // Filter status
        if (array_key_exists($status, $daftarStatus)) {
            $query->where('status_pesanan', $status);
        }

        // Filter tanggal
        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }

        if ($tanggalAkhir) {
            $query->whereDate('created_at', '<=', $tanggalAkhir);
        }

        // Ambil data dengan pagination
        $pesanan = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Hitung total barang pada setiap pesanan
        $pesanan->getCollection()->transform(function ($item) {
            $item->total_item = $item->detail->sum('jumlah');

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

    // Mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => [
                'required',
                Rule::in([
                    'pending',
                    'diproses',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
        ]);

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
