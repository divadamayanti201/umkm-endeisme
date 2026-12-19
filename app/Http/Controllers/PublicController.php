<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    private function applyActiveFilter($query)
    {
        $table = (new Product)->getTable();

        if (Schema::hasColumn($table, 'is_active')) {
            $query->where('is_active', true);
        } elseif (Schema::hasColumn($table, 'status')) {
            $query->where('status', 'aktif');
        }

        return $query;
    }

    private function resolveProductNameColumn(): string
    {
        $table = (new Product)->getTable();

        return Schema::hasColumn($table, 'name') ? 'name' : 'nama_produk';
    }

    public function beranda()
    {
        $produkUnggulan = $this->applyActiveFilter(
            Product::with(['category', 'variants'])
        )
            ->latest()
            ->take(4)
            ->get();

        $kategori = Category::all();

        return view('public.beranda', compact('produkUnggulan', 'kategori'));
    }

    public function index()
    {
        $produk = $this->applyActiveFilter(
            Product::with(['category', 'variants'])
        )
            ->latest()
            ->take(8)
            ->get();

        $kategori = Category::all();

        return view('public.beranda', compact('produk', 'kategori'));
    }

    public function katalog(Request $request)
    {
        $nameCol = $this->resolveProductNameColumn();

        $query = $this->applyActiveFilter(
            Product::with(['category', 'variants'])
        );

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        if ($request->filled('cari')) {
            $cari = trim((string) $request->cari);
            $query->where($nameCol, 'like', '%' . $cari . '%');
        }

        $produk = $query->latest()->paginate(8)->withQueryString();
        $kategori = Category::all();

        return view('public.katalog', compact('produk', 'kategori'));
    }

    public function detailProduk($id_produk)
    {
        $produk = $this->applyActiveFilter(
            Product::with(['category', 'variants'])
        )->findOrFail($id_produk);

        return view('public.detail-produk', compact('produk'));
    }
}