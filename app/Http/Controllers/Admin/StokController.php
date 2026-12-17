<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StokController extends Controller
{
    // MENAMPILKAN HALAMAN STOK
    public function index(Request $request)
    {
        // Ringkasan stok
        $totalVarian = DB::table('varian_produk')->count();

        $totalStok = DB::table('varian_produk')
            ->sum('stok');

        $stokMenipis = DB::table('varian_produk')
            ->whereBetween('stok', [1, 5])
            ->count();

        // Pencarian stok
        $kataKunci = $request->cari;

        $query = DB::table('varian_produk')
            ->leftJoin(
                'produk',
                'varian_produk.id_produk',
                '=',
                'produk.id_produk'
            )
            ->select(
                'varian_produk.*',
                'produk.nama_produk'
            );

        if ($kataKunci) {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('produk.nama_produk', 'like', "%{$kataKunci}%")
                    ->orWhere('varian_produk.code_varian', 'like', "%{$kataKunci}%")
                    ->orWhere('varian_produk.desain', 'like', "%{$kataKunci}%")
                    ->orWhere('varian_produk.warna', 'like', "%{$kataKunci}%");
            });
        }

        // Filter kondisi stok
        if ($request->kondisi === 'aman') {
            $query->where('varian_produk.stok', '>', 5);
        } elseif ($request->kondisi === 'menipis') {
            $query->whereBetween('varian_produk.stok', [1, 5]);
        } elseif ($request->kondisi === 'habis') {
            $query->where('varian_produk.stok', '<=', 0);
        }

        $varian = $query
            ->orderBy('produk.nama_produk')
            ->paginate(10)
            ->withQueryString();

        // Daftar varian untuk pilihan pada modal
        $daftarVarian = DB::table('varian_produk')
            ->leftJoin(
                'produk',
                'varian_produk.id_produk',
                '=',
                'produk.id_produk'
            )
            ->select(
                'varian_produk.*',
                'produk.nama_produk'
            )
            ->orderBy('produk.nama_produk')
            ->get();

        // Riwayat stok masuk
        $riwayatStok = DB::table('stok_masuk')
            ->join(
                'varian_produk',
                'stok_masuk.id_varian',
                '=',
                'varian_produk.id_varian'
            )
            ->leftJoin(
                'produk',
                'varian_produk.id_produk',
                '=',
                'produk.id_produk'
            )
            ->leftJoin(
                'users',
                'stok_masuk.id_user',
                '=',
                'users.id_user'
            )
            ->select(
                'stok_masuk.*',
                'varian_produk.warna',
                'varian_produk.ukuran',
                'produk.nama_produk',
                'users.nama as nama_petugas'
            )
            ->orderByDesc('stok_masuk.tanggal_masuk')
            ->limit(10)
            ->get();

        // Menyiapkan data untuk halaman Blade
        $varian->getCollection()->transform(function ($item) {
            $item->produk = (object) [
                'nama_produk' => $item->nama_produk
            ];

            return $item;
        });

        $daftarVarian->transform(function ($item) {
            $item->produk = (object) [
                'nama_produk' => $item->nama_produk
            ];

            return $item;
        });

        $riwayatStok->transform(function ($item) {
            $item->varian = (object) [
                'warna' => $item->warna,
                'ukuran' => $item->ukuran,
                'produk' => (object) [
                    'nama_produk' => $item->nama_produk
                ]
            ];

            $item->user = (object) [
                'nama' => $item->nama_petugas
            ];

            return $item;
        });

        return view('admin.stok.index', compact(
            'totalVarian',
            'totalStok',
            'stokMenipis',
            'varian',
            'daftarVarian',
            'riwayatStok',
            'kataKunci'
        ));
    }

    // MENYIMPAN STOK MASUK

public function store(Request $request)
{
    $request->validate([
        'id_varian' => 'required|exists:varian_produk,id_varian',
        'jumlah' => 'required|integer|min:1',
        'tanggal_masuk' => 'required|date',
        'keterangan' => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($request) {

        $varian = DB::table('varian_produk')
            ->where('id_varian', $request->id_varian)
            ->lockForUpdate()
            ->first();

        if (!$varian) {
            throw new \Exception('Varian produk tidak ditemukan.');
        }

        $stokSebelum = (int) $varian->stok;
        $jumlahMasuk = (int) $request->jumlah;
        $stokSesudah = $stokSebelum + $jumlahMasuk;

        // Memperbarui stok varian
        DB::table('varian_produk')
            ->where('id_varian', $request->id_varian)
            ->update([
                'stok' => $stokSesudah,
                'updated_at' => now(),
            ]);

        // Mencatat stok masuk
        DB::table('stok_masuk')->insert([
            'id_varian' => $request->id_varian,
            'id_user' => Auth::id(),
            'jumlah' => $jumlahMasuk,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mencatat riwayat perubahan stok
        DB::table('riwayat_stok')->insert([
            'id_varian' => $request->id_varian,
            'id_user' => Auth::id(),
            'jenis' => 'masuk',
            'jumlah' => $jumlahMasuk,
            'stok_sebelum' => $stokSebelum,
            'stok_sesudah' => $stokSesudah,
            'keterangan' => $request->keterangan ?? 'Penambahan stok melalui menu stok',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    return redirect()
        ->route('admin.stok.index')
        ->with('success', 'Stok barang berhasil ditambahkan.');
}

}
