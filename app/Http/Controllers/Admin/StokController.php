<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StokController extends Controller
{
    private function resolveStockColumn(string $table): string
    {
        foreach (['stok_sisa', 'stock', 'quantity', 'qty', 'stok'] as $col) {
            if (Schema::hasColumn($table, $col)) {
                return $col;
            }
        }

        return 'stok_sisa';
    }

    // MENAMPILKAN HALAMAN STOK
    public function index(Request $request)
    {
        $variantTable = Schema::hasTable('product_variants') ? 'product_variants' : 'varian_produk';
        $productTable = Schema::hasTable('products') ? 'products' : 'produk';
        $movementTable = Schema::hasTable('stock_movements') ? 'stock_movements' : 'stok_masuk';

        $prodNameCol = Schema::hasColumn($productTable, 'name') ? 'name' : 'nama_produk';
        $productPk = Schema::hasColumn($productTable, 'id')
    ? 'id'
    : 'id_produk';

$variantPk = Schema::hasColumn($variantTable, 'id')
    ? 'id'
    : 'id_varian';
        $productPk = Schema::hasColumn($productTable, 'id')
    ? 'id'
    : 'id_produk';

$variantPk = Schema::hasColumn($variantTable, 'id')
    ? 'id'
    : 'id_varian';
        $stockCol = $this->resolveStockColumn($variantTable);
        $varProdFk = Schema::hasColumn($variantTable, 'product_id') ? 'product_id' : 'id_produk';
        $varCodeCol = Schema::hasColumn($variantTable, 'sku')
            ? 'sku'
            : (Schema::hasColumn($variantTable, 'kode_varian')
                ? 'kode_varian'
                : (Schema::hasColumn($variantTable, 'code_varian') ? 'code_varian' : null));
        $varColorCol = Schema::hasColumn($variantTable, 'color')
            ? 'color'
            : (Schema::hasColumn($variantTable, 'warna') ? 'warna' : null);
        $varSizeCol = Schema::hasColumn($variantTable, 'size')
            ? 'size'
            : (Schema::hasColumn($variantTable, 'ukuran') ? 'ukuran' : null);
        $varDesignCol = Schema::hasColumn($variantTable, 'design')
            ? 'design'
            : (Schema::hasColumn($variantTable, 'desain') ? 'desain' : null);

        $userPk = Schema::hasColumn('users', 'id') ? 'id' : 'id_user';
        $userNameCol = Schema::hasColumn('users', 'name') ? 'name' : 'nama';

        // Ringkasan stok
        $totalVarian = DB::table($variantTable)->count();
        $totalStok = (int) DB::table($variantTable)->sum($stockCol);
        $stokMenipis = DB::table($variantTable)
            ->whereBetween($stockCol, [1, 5])
            ->count();

        // Pencarian stok
        $kataKunci = $request->cari;

        $query = DB::table($variantTable)
            ->leftJoin(
                $productTable,
                "{$variantTable}.{$varProdFk}",
                '=',
                "{$productTable}.{$productPk}"
            )
            ->select(
                "{$variantTable}.*",
                "{$productTable}.{$prodNameCol} as nama_produk",
                "{$variantTable}.{$stockCol} as stok_val"
            );

        if ($kataKunci) {
            $query->where(function ($q) use ($kataKunci, $productTable, $prodNameCol, $variantTable, $varCodeCol, $varColorCol, $varDesignCol) {
                $q->where("{$productTable}.{$prodNameCol}", 'like', "%{$kataKunci}%");

                if ($varCodeCol) {
                    $q->orWhere("{$variantTable}.{$varCodeCol}", 'like', "%{$kataKunci}%");
                }
                if ($varDesignCol) {
                    $q->orWhere("{$variantTable}.{$varDesignCol}", 'like', "%{$kataKunci}%");
                }
                if ($varColorCol) {
                    $q->orWhere("{$variantTable}.{$varColorCol}", 'like', "%{$kataKunci}%");
                }
            });
        }

        // Filter kondisi stok
        if ($request->kondisi === 'aman') {
            $query->where("{$variantTable}.{$stockCol}", '>', 5);
        } elseif ($request->kondisi === 'menipis') {
            $query->whereBetween("{$variantTable}.{$stockCol}", [1, 5]);
        } elseif ($request->kondisi === 'habis') {
            $query->where("{$variantTable}.{$stockCol}", '<=', 0);
        }

        $varian = $query
            ->orderBy("{$productTable}.{$prodNameCol}")
            ->paginate(10)
            ->withQueryString();

        // Daftar varian untuk pilihan pada modal
        $daftarVarian = DB::table($variantTable)
            ->leftJoin(
                $productTable,
                "{$variantTable}.{$varProdFk}",
                '=',
                "{$productTable}.{$productPk}"
            )
            ->select(
                "{$variantTable}.*",
                "{$productTable}.{$prodNameCol} as nama_produk",
                "{$variantTable}.{$stockCol} as stok_val"
            )
            ->orderBy("{$productTable}.{$prodNameCol}")
            ->get();

        // Riwayat stok masuk / pergerakan stok
        $movVarFk = Schema::hasColumn($movementTable, 'product_variant_id') ? 'product_variant_id' : 'id_varian';
        $movUserFk = Schema::hasColumn($movementTable, 'user_id') ? 'user_id' : 'id_user';
        $movDateCol = Schema::hasColumn($movementTable, 'created_at') ? 'created_at' : 'tanggal_masuk';
        $movQtyCol = Schema::hasColumn($movementTable, 'quantity')
            ? 'quantity'
            : (Schema::hasColumn($movementTable, 'jumlah') ? 'jumlah' : 'qty');
        $movNoteCol = Schema::hasColumn($movementTable, 'note')
            ? 'note'
            : (Schema::hasColumn($movementTable, 'keterangan') ? 'keterangan' : null);

        $riwayatQuery = DB::table($movementTable)
            ->leftJoin(
                $variantTable,
                "{$movementTable}.{$movVarFk}",
                '=',
                "{$variantTable}.{$variantPk}"
            )
            ->leftJoin(
                $productTable,
                "{$variantTable}.{$varProdFk}",
                '=',
                "{$productTable}.{$productPk}"
            )
            ->leftJoin(
                'users',
                "{$movementTable}.{$movUserFk}",
                '=',
                "users.{$userPk}"
            )
            ->select(
                "{$movementTable}.*",
                "{$movementTable}.{$movQtyCol} as jumlah_val",
                "{$movementTable}.{$movDateCol} as tanggal_val",
                $movNoteCol ? "{$movementTable}.{$movNoteCol} as keterangan_val" : DB::raw("'' as keterangan_val"),
                $varColorCol ? "{$variantTable}.{$varColorCol} as warna_val" : DB::raw("'' as warna_val"),
                $varSizeCol ? "{$variantTable}.{$varSizeCol} as ukuran_val" : DB::raw("'' as ukuran_val"),
                
                "{$productTable}.{$prodNameCol} as nama_produk",
                "users.{$userNameCol} as nama_petugas"
                
            );

        if ($movementTable === 'stock_movements' && Schema::hasColumn($movementTable, 'type')) {
            $riwayatQuery->whereIn("{$movementTable}.type", ['masuk', 'in']);
        }

        $riwayatStok = $riwayatQuery
            ->orderByDesc("{$movementTable}.{$movDateCol}")
            ->limit(10)
            ->get();

        // Menyiapkan data untuk halaman Blade
       $varian->getCollection()->transform(function ($item) {
    $item->stok = $item->stok_val ?? ($item->stok ?? 0);
    $kode = $item->sku ?? ($item->kode_varian ?? ($item->code_varian ?? null));
    $item->kode_varian = $kode;
    $item->code_varian = $kode;
    $item->desain = $item->desain ?? ($item->design ?? '-');
    $item->produk = (object) [
        'nama_produk' => $item->nama_produk ?? '-',
        'name' => $item->nama_produk ?? '-',
    ];

    return $item;
});

        $daftarVarian->transform(function ($item) {
            $item->id_varian = $item->id ?? ($item->id_varian ?? null);
            $item->stok = $item->stok_val ?? ($item->stok ?? 0);
            $item->desain = $item->desain ?? ($item->design ?? 'Tanpa desain');
            $item->produk = (object) [
                'nama_produk' => $item->nama_produk ?? '-',
                'name' => $item->nama_produk ?? '-',
            ];

            return $item;
        });

        $riwayatStok->transform(function ($item) {
            $item->jumlah = $item->jumlah_val ?? ($item->jumlah ?? 0);
            $item->tanggal_masuk = $item->tanggal_val ?? ($item->tanggal_masuk ?? $item->created_at ?? null);
            $item->keterangan = $item->keterangan_val ?? ($item->keterangan ?? '');
            $item->varian = (object) [
                'warna' => $item->warna_val ?? '',
                'ukuran' => $item->ukuran_val ?? '',
                'produk' => (object) [
                    'nama_produk' => $item->nama_produk ?? '-',
                    'name' => $item->nama_produk ?? '-',
                ],
            ];
            $item->user = (object) [
                'nama' => $item->nama_petugas ?? '-',
                'name' => $item->nama_petugas ?? '-',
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
        $variantTable = Schema::hasTable('product_variants') ? 'product_variants' : 'varian_produk';
        $movementTable = Schema::hasTable('stock_movements') ? 'stock_movements' : 'stok_masuk';
        $stockCol = $this->resolveStockColumn($variantTable);
        $varPk = Schema::hasColumn($variantTable, 'id') ? 'id' : 'id_varian';

        $request->validate([
            'id_varian' => "required|exists:{$variantTable},{$varPk}",
            'jumlah' => 'required|integer|min:1|max:2147483647',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $variantTable, $movementTable, $stockCol, $varPk) {
            $varian = DB::table($variantTable)
                ->where($varPk, $request->id_varian)
                ->lockForUpdate()
                ->first();

            if (!$varian) {
                throw new \Exception('Varian produk tidak ditemukan.');
            }

            $stokSebelum = (int) ($varian->{$stockCol} ?? 0);
$jumlahMasuk = (int) $request->jumlah;

$batasMaksimalStok = 4294967295;

if ($jumlahMasuk > $batasMaksimalStok - $stokSebelum) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'jumlah' => 'Jumlah stok melebihi batas maksimum penyimpanan.'
    ]);
}

$stokSesudah = $stokSebelum + $jumlahMasuk;

            DB::table($variantTable)
                ->where($varPk, $request->id_varian)
                ->update([
                    $stockCol => $stokSesudah,
                    'updated_at' => now(),
                ]);

            if ($movementTable === 'stock_movements') {
                $payload = [
                    'product_variant_id' => $request->id_varian,
                    'quantity' => $jumlahMasuk,
                    'created_at' => $request->tanggal_masuk . ' ' . now()->format('H:i:s'),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn($movementTable, 'user_id')) {
                    $payload['user_id'] = Auth::id();
                }
                if (Schema::hasColumn($movementTable, 'type')) {
                    $payload['type'] = 'masuk';
                }
                if (Schema::hasColumn($movementTable, 'note')) {
                    $payload['note'] = $request->keterangan;
                }

                DB::table($movementTable)->insert($payload);
            } else {
                DB::table($movementTable)->insert([
                    'id_varian' => $request->id_varian,
                    'id_user' => Auth::id(),
                    'jumlah' => $jumlahMasuk,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'keterangan' => $request->keterangan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (Schema::hasTable('riwayat_stok')) {
                $riwayatData = [
                    'jumlah' => $jumlahMasuk,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => $request->keterangan ?? 'Penambahan stok melalui menu stok',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('riwayat_stok', 'id_varian')) {
                    $riwayatData['id_varian'] = $request->id_varian;
                } elseif (Schema::hasColumn('riwayat_stok', 'product_variant_id')) {
                    $riwayatData['product_variant_id'] = $request->id_varian;
                }

                if (Schema::hasColumn('riwayat_stok', 'id_user')) {
                    $riwayatData['id_user'] = Auth::id();
                } elseif (Schema::hasColumn('riwayat_stok', 'user_id')) {
                    $riwayatData['user_id'] = Auth::id();
                }

                if (Schema::hasColumn('riwayat_stok', 'jenis')) {
                    $riwayatData['jenis'] = 'masuk';
                }

                DB::table('riwayat_stok')->insert($riwayatData);
            }
        });

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Stok barang berhasil ditambahkan.');
    }
}