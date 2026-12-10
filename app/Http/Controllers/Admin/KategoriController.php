<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    // Menampilkan daftar kategori
    public function index(Request $request)
    {
        $kataKunci = $request->input('cari');

        $kategori = DB::table('kategori')
            ->select('kategori.*')
            ->selectSub(function ($query) {
                $query->from('produk')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'produk.id_kategori',
                        'kategori.id_kategori'
                    );
            }, 'jumlah_produk')
            ->when($kataKunci, function ($query) use ($kataKunci) {
                $query->where(
                    'nama_kategori',
                    'like',
                    '%' . $kataKunci . '%'
                );
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        $totalKategori = DB::table('kategori')->count();

        return view('admin.kategori.index', compact(
            'kategori',
            'kataKunci',
            'totalKategori'
        ));
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        DB::table('kategori')->insert([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'created_at' => now(),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Memperbarui kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:1000',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
        ]);

        $kategori = DB::table('kategori')
            ->where('id_kategori', $id)
            ->first();

        if (!$kategori) {
            return back()->with('error', 'Kategori tidak ditemukan.');
        }

        DB::table('kategori')
            ->where('id_kategori', $id)
            ->update([
                'nama_kategori' => $request->nama_kategori,
                'deskripsi' => $request->deskripsi,
            ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy($id)
    {
        $kategori = DB::table('kategori')
            ->where('id_kategori', $id)
            ->first();

        if (!$kategori) {
            return back()->with('error', 'Kategori tidak ditemukan.');
        }

        $jumlahProduk = DB::table('produk')
            ->where('id_kategori', $id)
            ->count();

        if ($jumlahProduk > 0) {
            return back()->with(
                'error',
                'Kategori tidak bisa dihapus karena masih digunakan oleh produk.'
            );
        }

        DB::table('kategori')
            ->where('id_kategori', $id)
            ->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
