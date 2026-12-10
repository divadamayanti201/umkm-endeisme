<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kataKunci = trim($request->input('kata_kunci', ''));

        $query = DB::table('produk')
            ->leftJoin('kategori', 'produk.id_kategori', '=', 'kategori.id_kategori')
            ->select('produk.*', 'kategori.nama_kategori')
            ->selectSub(function ($q) {
                $q->from('varian_produk')->selectRaw('COUNT(*)')
                    ->whereColumn('varian_produk.id_produk', 'produk.id_produk');
            }, 'total_varian')
            ->selectSub(function ($q) {
                $q->from('varian_produk')->selectRaw('COALESCE(SUM(stok), 0)')
                    ->whereColumn('varian_produk.id_produk', 'produk.id_produk');
            }, 'total_stok');

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('produk.nama_produk', 'like', "%{$kataKunci}%")
                    ->orWhere('produk.kode_produk', 'like', "%{$kataKunci}%")
                    ->orWhere('kategori.nama_kategori', 'like', "%{$kataKunci}%")
                    ->orWhereExists(function ($sub) use ($kataKunci) {
                        $sub->select(DB::raw(1))->from('varian_produk')
                            ->whereColumn('varian_produk.id_produk', 'produk.id_produk')
                            ->where(function ($v) use ($kataKunci) {
                                $v->where('desain', 'like', "%{$kataKunci}%")
                                    ->orWhere('warna', 'like', "%{$kataKunci}%")
                                    ->orWhere('ukuran', 'like', "%{$kataKunci}%");
                            });
                    });
            });
        }

        $produk = $query->orderByDesc('produk.created_at')->paginate(10)->withQueryString();
        $idProduk = $produk->getCollection()->pluck('id_produk');
        $varianPerProduk = DB::table('varian_produk')->whereIn('id_produk', $idProduk)
            ->orderBy('ukuran')->get()->groupBy('id_produk');

        $produk->getCollection()->transform(function ($item) use ($varianPerProduk) {
            $item->daftar_varian = $varianPerProduk->get($item->id_produk, collect());
            return $item;
        });

        $totalProduk = DB::table('produk')->count();
        $totalKategori = DB::table('kategori')->count();
        $totalVarian = DB::table('varian_produk')->count();
        $kategori = DB::table('kategori')->orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact(
            'produk', 'totalProduk', 'totalKategori', 'totalVarian', 'kategori', 'kataKunci'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => 'nullable|string|max:100|unique:produk,kode_produk',
            'id_kategori' => 'nullable|exists:kategori,id_kategori',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'varian' => 'required|array|min:1',
            'varian.*.desain' => 'required|string|max:100',
            'varian.*.warna' => 'required|string|max:100',
            'varian.*.ukuran' => 'required|string|max:30',
            'varian.*.stok' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $namaFoto = $request->hasFile('foto')
                ? $request->file('foto')->store('produk', 'public') : null;

            $idProduk = DB::table('produk')->insertGetId([
                'nama_produk' => $validated['nama_produk'],
                'kode_produk' => $validated['kode_produk'] ?? null,
                'id_kategori' => $validated['id_kategori'] ?? null,
                'harga' => $validated['harga'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'foto' => $namaFoto,
                'status' => $validated['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($validated['varian'] as $varian) {
                DB::table('varian_produk')->insert([
                    'id_produk' => $idProduk,
                    'desain' => $varian['desain'],
                    'warna' => $varian['warna'],
                    'ukuran' => $varian['ukuran'],
                    'stok' => $varian['stok'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.produk.index')->with('success', 'Produk dan seluruh variannya berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        abort_unless($produk, 404);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => ['nullable', 'string', 'max:100', Rule::unique('produk', 'kode_produk')->ignore($id, 'id_produk')],
            'id_kategori' => 'nullable|exists:kategori,id_kategori',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'varian' => 'required|array|min:1',
            'varian.*.id_varian' => 'nullable|integer',
            'varian.*.desain' => 'required|string|max:100',
            'varian.*.warna' => 'required|string|max:100',
            'varian.*.ukuran' => 'required|string|max:30',
            'varian.*.stok' => 'required|integer|min:0',
        ]);

        $fotoBaru = null;
        DB::transaction(function () use ($request, $validated, $id, &$fotoBaru) {
            $dataProduk = [
                'nama_produk' => $validated['nama_produk'],
                'kode_produk' => $validated['kode_produk'] ?? null,
                'id_kategori' => $validated['id_kategori'] ?? null,
                'harga' => $validated['harga'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'status' => $validated['status'],
                'updated_at' => now(),
            ];

            if ($request->hasFile('foto')) {
                $fotoBaru = $request->file('foto')->store('produk', 'public');
                $dataProduk['foto'] = $fotoBaru;
            }
            DB::table('produk')->where('id_produk', $id)->update($dataProduk);

            foreach ($validated['varian'] as $varian) {
                $dataVarian = [
                    'desain' => $varian['desain'],
                    'warna' => $varian['warna'],
                    'ukuran' => $varian['ukuran'],
                    'stok' => $varian['stok'],
                    'updated_at' => now(),
                ];

                if (!empty($varian['id_varian'])) {
                    $milikProduk = DB::table('varian_produk')
                        ->where('id_varian', $varian['id_varian'])
                        ->where('id_produk', $id)->exists();
                    if (!$milikProduk) {
                        abort(422, 'Varian yang dikirim tidak sesuai dengan produk.');
                    }
                    $varianLama = DB::table('varian_produk')
                        ->where('id_varian', $varian['id_varian'])
                        ->where('id_produk', $id)->first();

                    DB::table('varian_produk')->where('id_varian', $varian['id_varian'])
                        ->where('id_produk', $id)->update($dataVarian);

                    if ((int) $varianLama->stok !== (int) $varian['stok']) {
                        DB::table('riwayat_stok')->insert([
                            'id_varian' => $varian['id_varian'],
                            'id_user' => Auth::id(),
                            'jenis' => 'penyesuaian',
                            'jumlah' => abs((int) $varian['stok'] - (int) $varianLama->stok),
                            'stok_sebelum' => (int) $varianLama->stok,
                            'stok_sesudah' => (int) $varian['stok'],
                            'keterangan' => 'Penyesuaian stok melalui edit produk',
                            'created_at' => now(),
                        ]);
                    }
                } else {
                    $dataVarian['id_produk'] = $id;
                    $dataVarian['created_at'] = now();
                    $idVarianBaru = DB::table('varian_produk')->insertGetId($dataVarian);
                    if ((int) $varian['stok'] > 0) {
                        DB::table('riwayat_stok')->insert([
                            'id_varian' => $idVarianBaru,
                            'id_user' => Auth::id(),
                            'jenis' => 'masuk',
                            'jumlah' => (int) $varian['stok'],
                            'stok_sebelum' => 0,
                            'stok_sesudah' => (int) $varian['stok'],
                            'keterangan' => 'Stok awal varian baru',
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        });

        if ($fotoBaru && $produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = DB::table('produk')->where('id_produk', $id)->first();
        abort_unless($produk, 404);

        $idVarian = DB::table('varian_produk')->where('id_produk', $id)->pluck('id_varian');
        $dipakaiTransaksi = DB::table('detail_transaksi')->whereIn('id_varian', $idVarian)->exists();
        $dipakaiPesanan = DB::table('detail_pesanan')->whereIn('id_varian', $idVarian)->exists();
        $adaRiwayat = DB::table('riwayat_stok')->whereIn('id_varian', $idVarian)->exists();
        $adaStokMasuk = DB::table('stok_masuk')->whereIn('id_varian', $idVarian)->exists();

        if ($dipakaiTransaksi || $dipakaiPesanan || $adaRiwayat || $adaStokMasuk) {
            return redirect()->route('admin.produk.index')->with('error',
                'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi, pesanan, atau stok. Nonaktifkan produk jika tidak ingin menampilkannya lagi.');
        }

        DB::transaction(function () use ($id, $idVarian) {
            DB::table('varian_produk')->whereIn('id_varian', $idVarian)->delete();
            DB::table('produk')->where('id_produk', $id)->delete();
        });

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
