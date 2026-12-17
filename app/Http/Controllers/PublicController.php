<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function beranda()
    {
        $produkUnggulan = Produk::with(['kategori', 'varian'])
            ->where('status', 'aktif')
            ->latest()
            ->take(4)
            ->get();

        $kategori = Kategori::all();

        return view('public.beranda', compact('produkUnggulan', 'kategori'));
    }

    public function katalog(Request $request)
    {
        $query = Produk::with(['kategori', 'varian'])
            ->where('status', 'aktif');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('cari')) {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        }

        $produk = $query->latest()->paginate(8)->withQueryString();
        $kategori = Kategori::all();

        return view('public.katalog', compact('produk', 'kategori'));
    }

    public function detailProduk($id_produk)
    {
        $produk = Produk::with(['kategori', 'varian'])
            ->where('status', 'aktif')
            ->findOrFail($id_produk);

        return view('public.detail-produk', compact('produk'));
    }
}