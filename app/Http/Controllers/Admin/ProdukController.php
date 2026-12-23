<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProdukController extends Controller
{
    private function resolveProductTable(): string
    {
        return Schema::hasTable('products') ? 'products' : 'produk';
    }

    private function resolveCategoryTable(): string
    {
        return Schema::hasTable('categories') ? 'categories' : 'kategori';
    }

    private function resolveVariantTable(): string
    {
        return Schema::hasTable('product_variants') ? 'product_variants' : 'varian_produk';
    }

    private function resolveProductPrimaryKey(string $table): string
    {
        return Schema::hasColumn($table, 'id') ? 'id' : 'id_produk';
    }

    private function resolveVariantPrimaryKey(string $table): string
    {
        return Schema::hasColumn($table, 'id') ? 'id' : 'id_varian';
    }

    private function resolveCategoryPrimaryKey(string $table): string
    {
        return Schema::hasColumn($table, 'id') ? 'id' : 'id_kategori';
    }

    private function resolveStockColumn(string $variantTable): string
    {
        foreach (['stok_sisa', 'stock', 'quantity', 'qty', 'stok'] as $col) {
            if (Schema::hasColumn($variantTable, $col)) {
                return $col;
            }
        }

        return 'stok_sisa';
    }

    private function resolveVariantFk(string $variantTable): string
    {
        return Schema::hasColumn($variantTable, 'product_id') ? 'product_id' : 'id_produk';
    }

    private function resolveCategoryFk(string $productTable): string
    {
        return Schema::hasColumn($productTable, 'category_id') ? 'category_id' : 'id_kategori';
    }

    private function resolveProductNameCol(string $productTable): string
    {
        return Schema::hasColumn($productTable, 'name') ? 'name' : 'nama_produk';
    }

    private function resolveProductCodeCol(string $productTable): ?string
    {
        if (Schema::hasColumn($productTable, 'sku')) {
            return 'sku';
        }

        if (Schema::hasColumn($productTable, 'kode_produk')) {
            return 'kode_produk';
        }

        return null;
    }

    private function resolveProductPriceCol(string $productTable): string
    {
        return Schema::hasColumn($productTable, 'price') ? 'price' : 'harga';
    }

    private function resolveProductDescCol(string $productTable): ?string
    {
        if (Schema::hasColumn($productTable, 'description')) {
            return 'description';
        }

        if (Schema::hasColumn($productTable, 'deskripsi')) {
            return 'deskripsi';
        }

        return null;
    }

    private function resolveProductImageCol(string $productTable): ?string
    {
        if (Schema::hasColumn($productTable, 'image')) {
            return 'image';
        }

        if (Schema::hasColumn($productTable, 'foto')) {
            return 'foto';
        }

        return null;
    }

    private function resolveCategoryNameCol(string $categoryTable): string
    {
        return Schema::hasColumn($categoryTable, 'name') ? 'name' : 'nama_kategori';
    }

    private function normalizeStatusForDb(string $productTable, string $statusInput): array
    {
        if (Schema::hasColumn($productTable, 'is_active')) {
            return [
                'is_active',
                in_array($statusInput, ['aktif', 'active', '1', 1, true], true) ? 1 : 0
            ];
        }

        return ['status', $statusInput];
    }

    private function normalizeStatusForView($item): string
    {
        if (isset($item->status)) {
            return (string) $item->status;
        }

        if (isset($item->is_active)) {
            return (int) $item->is_active === 1 ? 'aktif' : 'nonaktif';
        }

        return 'aktif';
    }

    public function index(Request $request)
    {
        $kataKunci = trim($request->input('kata_kunci', ''));

        $productTable = $this->resolveProductTable();
        $categoryTable = $this->resolveCategoryTable();
        $variantTable = $this->resolveVariantTable();

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);
        $catNameCol = $this->resolveCategoryNameCol($categoryTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $productPk = $this->resolveProductPrimaryKey($productTable);
        $variantPk = $this->resolveVariantPrimaryKey($variantTable);
        $categoryPk = $this->resolveCategoryPrimaryKey($categoryTable);
        $stockCol = $this->resolveStockColumn($variantTable);

        $varCodeCol = collect(['sku', 'code_varian', 'kode_varian'])
            ->first(fn ($col) => Schema::hasColumn($variantTable, $col));

        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');
        $hasColorCol = Schema::hasColumn($variantTable, 'warna');
        $hasSizeCol = Schema::hasColumn($variantTable, 'ukuran');
        $sizeOrderCol = $hasSizeCol ? 'ukuran' : $variantPk;

        $selects = [
            "{$productTable}.*",
            "{$productTable}.{$productPk} as id_produk",
            "{$productTable}.{$prodNameCol} as nama_produk",
            "{$productTable}.{$prodPriceCol} as harga",
            "{$productTable}.{$catFk} as id_kategori",
            "{$categoryTable}.{$catNameCol} as nama_kategori",
        ];

        if ($prodCodeCol) {
            $selects[] = "{$productTable}.{$prodCodeCol} as kode_produk";
        }

        if ($prodDescCol) {
            $selects[] = "{$productTable}.{$prodDescCol} as deskripsi";
        }

        if ($prodImageCol) {
            $selects[] = "{$productTable}.{$prodImageCol} as foto";
        }

        $query = DB::table($productTable)
            ->leftJoin(
                $categoryTable,
                "{$productTable}.{$catFk}",
                '=',
                "{$categoryTable}.{$categoryPk}"
            )
            ->select($selects)
            ->selectSub(function ($q) use ($variantTable, $varFk, $productTable, $productPk) {
                $q->from($variantTable)
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        "{$variantTable}.{$varFk}",
                        "{$productTable}.{$productPk}"
                    );
            }, 'total_varian')
            ->selectSub(function ($q) use (
                $variantTable,
                $varFk,
                $stockCol,
                $productTable,
                $productPk
            ) {
                $q->from($variantTable)
                    ->selectRaw("COALESCE(SUM({$stockCol}), 0)")
                    ->whereColumn(
                        "{$variantTable}.{$varFk}",
                        "{$productTable}.{$productPk}"
                    );
            }, 'total_stok');

        if ($kataKunci !== '') {
            $query->where(function ($q) use (
                $kataKunci,
                $productTable,
                $prodNameCol,
                $prodCodeCol,
                $categoryTable,
                $catNameCol,
                $variantTable,
                $varFk,
                $productPk,
                $varCodeCol,
                $hasDesignCol,
                $hasColorCol,
                $hasSizeCol
            ) {
                $q->where(
                    "{$productTable}.{$prodNameCol}",
                    'like',
                    "%{$kataKunci}%"
                )->orWhere(
                    "{$categoryTable}.{$catNameCol}",
                    'like',
                    "%{$kataKunci}%"
                );

                if ($prodCodeCol) {
                    $q->orWhere(
                        "{$productTable}.{$prodCodeCol}",
                        'like',
                        "%{$kataKunci}%"
                    );
                }

                if ($varCodeCol || $hasDesignCol || $hasColorCol || $hasSizeCol) {
                    $q->orWhereExists(function ($sub) use (
                        $kataKunci,
                        $variantTable,
                        $varFk,
                        $productTable,
                        $productPk,
                        $varCodeCol,
                        $hasDesignCol,
                        $hasColorCol,
                        $hasSizeCol
                    ) {
                        $sub->select(DB::raw(1))
                            ->from($variantTable)
                            ->whereColumn(
                                "{$variantTable}.{$varFk}",
                                "{$productTable}.{$productPk}"
                            )
                            ->where(function ($v) use (
                                $kataKunci,
                                $varCodeCol,
                                $hasDesignCol,
                                $hasColorCol,
                                $hasSizeCol
                            ) {
                                $first = true;

                                foreach ([
                                    $varCodeCol,
                                    $hasDesignCol ? 'desain' : null,
                                    $hasColorCol ? 'warna' : null,
                                    $hasSizeCol ? 'ukuran' : null,
                                ] as $col) {
                                    if (!$col) {
                                        continue;
                                    }

                                    if ($first) {
                                        $v->where($col, 'like', "%{$kataKunci}%");
                                        $first = false;
                                    } else {
                                        $v->orWhere($col, 'like', "%{$kataKunci}%");
                                    }
                                }
                            });
                    });
                }
            });
        }

        $produk = $query
            ->orderByDesc("{$productTable}.created_at")
            ->paginate(10)
            ->withQueryString();

        $idProduk = $produk->getCollection()->pluck('id_produk');

        $varianPerProduk = $idProduk->isEmpty()
            ? collect()
            : DB::table($variantTable)
                ->whereIn($varFk, $idProduk)
                ->orderBy($sizeOrderCol)
                ->get()
                ->map(function ($v) use ($varFk, $variantPk, $stockCol, $varCodeCol) {
                    $v->id_varian = $v->{$variantPk} ?? null;
                    $v->id_produk = $v->{$varFk} ?? ($v->id_produk ?? null);
                    $v->stok = $v->{$stockCol} ?? ($v->stok ?? 0);
                    $v->kode_varian = $varCodeCol
                        ? ($v->{$varCodeCol} ?? null)
                        : ($v->kode_varian ?? null);
                    $v->desain = $v->desain ?? '-';
                    $v->warna = $v->warna ?? '-';
                    $v->ukuran = $v->ukuran ?? '-';

                    return $v;
                })
                ->groupBy('id_produk');

        $produk->getCollection()->transform(function ($item) use ($varianPerProduk) {
            $item->id_produk = $item->id_produk ?? null;
            $item->kode_produk = $item->kode_produk ?? ($item->sku ?? ($item->code ?? '-'));
            $item->foto = $item->foto ?? ($item->image ?? null);
            $item->deskripsi = $item->deskripsi ?? ($item->description ?? '');
            $item->status = $this->normalizeStatusForView($item);
            $item->daftar_varian = $varianPerProduk->get($item->id_produk, collect());

            return $item;
        });

        $totalProduk = DB::table($productTable)->count();
        $totalKategori = DB::table($categoryTable)->count();
        $totalVarian = DB::table($variantTable)->count();

        $kategori = DB::table($categoryTable)
            ->select('*', "{$categoryPk} as id_kategori", "{$catNameCol} as nama_kategori")
            ->orderBy($catNameCol)
            ->get();

        return view('admin.produk.index', compact(
            'produk',
            'totalProduk',
            'totalKategori',
            'totalVarian',
            'kategori',
            'kataKunci'
        ));
    }
    public function store(StoreProductRequest $request)
    {
        $productTable = $this->resolveProductTable();
        $categoryTable = $this->resolveCategoryTable();
        $categoryPk = $this->resolveCategoryPrimaryKey($categoryTable);
        $productPk = $this->resolveProductPrimaryKey($productTable);
        $variantTable = $this->resolveVariantTable();

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $stockCol = $this->resolveStockColumn($variantTable);

        $variantCodeCol = collect(['sku', 'code_varian', 'kode_varian'])
            ->first(fn ($col) => Schema::hasColumn($variantTable, $col));

        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');
        $hasColorCol = Schema::hasColumn($variantTable, 'warna');
        $hasSizeCol = Schema::hasColumn($variantTable, 'ukuran');
        $hasInitialStockCol = Schema::hasColumn($variantTable, 'stok_awal');
         
$validated = $request->validated();

        DB::transaction(function () use (
            $request,
            $validated,
            $productTable,
            $categoryPk,
            $productPk,
            $variantTable,
            $variantCodeCol,
            $prodNameCol,
            $prodCodeCol,
            $prodPriceCol,
            $prodDescCol,
            $prodImageCol,
            $catFk,
            $varFk,
            $stockCol,
            $hasDesignCol,
            $hasColorCol,
            $hasSizeCol,
            $hasInitialStockCol
        ) {
            $fotoPath = $request->hasFile('foto')
                ? $request->file('foto')->store('produk', 'public')
                : null;

            [$statusCol, $statusVal] = $this->normalizeStatusForDb(
                $productTable,
                $validated['status']
            );

            $dataProduk = [
                $prodNameCol => $validated['nama_produk'],
                $prodPriceCol => $validated['harga'],
                $statusCol => $statusVal,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn($productTable, $catFk)) {
                $dataProduk[$catFk] = $validated['id_kategori'] ?? null;
            }

            if ($prodCodeCol) {
                $dataProduk[$prodCodeCol] = $validated['kode_produk'] ?? null;
            }

            if ($prodDescCol) {
                $dataProduk[$prodDescCol] = $validated['deskripsi'] ?? null;
            }

            if ($prodImageCol && $fotoPath) {
                $dataProduk[$prodImageCol] = $fotoPath;
            }

            $idProduk = DB::table($productTable)
                ->insertGetId($dataProduk, $productPk);

            foreach ($validated['varian'] as $varian) {
                $dataVarian = [
                    $varFk => $idProduk,
                    $stockCol => (int) $varian['stok'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if ($variantCodeCol) {
                    $dataVarian[$variantCodeCol] = $varian['code_varian'];
                }

                if ($hasInitialStockCol) {
                    $dataVarian['stok_awal'] = (int) $varian['stok'];
                }

                if ($hasDesignCol && isset($varian['desain'])) {
                    $dataVarian['desain'] = $varian['desain'];
                }

                if ($hasColorCol && isset($varian['warna'])) {
                    $dataVarian['warna'] = $varian['warna'];
                }

                if ($hasSizeCol && isset($varian['ukuran'])) {
                    $dataVarian['ukuran'] = $varian['ukuran'];
                }

                DB::table($variantTable)->insert($dataVarian);
            }
        });

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk dan seluruh variannya berhasil ditambahkan.');
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $productTable = $this->resolveProductTable();
        $productPk = $this->resolveProductPrimaryKey($productTable);

        $produk = DB::table($productTable)
            ->where($productPk, $id)
            ->first();

        abort_unless($produk, 404);

        $categoryTable = $this->resolveCategoryTable();
        $variantTable = $this->resolveVariantTable();

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $categoryPk = $this->resolveCategoryPrimaryKey($categoryTable);
        $variantPk = $this->resolveVariantPrimaryKey($variantTable);

        $variantCodeCol = collect(['sku', 'code_varian', 'kode_varian'])
            ->first(fn ($col) => Schema::hasColumn($variantTable, $col));

        $stockCol = $this->resolveStockColumn($variantTable);
        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');
        $hasColorCol = Schema::hasColumn($variantTable, 'warna');
        $hasSizeCol = Schema::hasColumn($variantTable, 'ukuran');

        $rules = [
            'nama_produk' => 'required|string|max:255',
            'id_kategori' => "nullable|exists:{$categoryTable},{$categoryPk}",
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'varian' => 'required|array|min:1',
            'varian.*.id_varian' => 'nullable|integer',
            'varian.*.stok' => 'required|integer|min:0',
        ];

        if ($prodCodeCol) {
            $rules['kode_produk'] = [
                'nullable',
                'string',
                'max:100',
                Rule::unique($productTable, $prodCodeCol)->ignore($id, $productPk),
            ];
        }

        if ($hasDesignCol) {
            $rules['varian.*.desain'] = 'required|string|max:100';
        }

        if ($hasColorCol) {
            $rules['varian.*.warna'] = 'required|string|max:100';
        }

        if ($hasSizeCol) {
            $rules['varian.*.ukuran'] = 'required|string|max:30';
        }

 $validated = $request->validated();
        $fotoBaru = null;
        $fotoLama = $prodImageCol ? ($produk->{$prodImageCol} ?? null) : null;

        DB::transaction(function () use (
            $request,
            $validated,
            $id,
            &$fotoBaru,
            $productTable,
            $variantTable,
            $prodNameCol,
            $prodCodeCol,
            $prodPriceCol,
            $prodDescCol,
            $prodImageCol,
            $catFk,
            $varFk,
            $stockCol,
            $hasDesignCol,
            $hasColorCol,
            $hasSizeCol,
            $productPk,
            $variantPk,
            $variantCodeCol
        ) 
        
        {             [$statusCol, $statusVal] = $this->normalizeStatusForDb(
                $productTable,
                $validated['status']
            );

            $dataProduk = [
                $prodNameCol => $validated['nama_produk'],
                $prodPriceCol => $validated['harga'],
                $statusCol => $statusVal,
                'updated_at' => now(),
            ];

            if (Schema::hasColumn($productTable, $catFk)) {
                $dataProduk[$catFk] = $validated['id_kategori'] ?? null;
            }

            if ($prodCodeCol) {
                $dataProduk[$prodCodeCol] = $validated['kode_produk'] ?? null;
            }

            if ($prodDescCol) {
                $dataProduk[$prodDescCol] = $validated['deskripsi'] ?? null;
            }

            if ($request->hasFile('foto')) {
                $fotoBaru = $request->file('foto')->store('produk', 'public');

                if ($prodImageCol) {
                    $dataProduk[$prodImageCol] = $fotoBaru;
                }
            }

            DB::table($productTable)
                ->where($productPk, $id)
                ->update($dataProduk);

            $hasMovementTable = Schema::hasTable('stock_movements');
            $hasHistoryTable = Schema::hasTable('riwayat_stok');

            foreach ($validated['varian'] as $varian) {
                $dataVarian = [
                    $stockCol => (int) $varian['stok'],
                    'updated_at' => now(),
                ];

                if ($variantCodeCol) {
                    $dataVarian[$variantCodeCol] = $varian['code_varian'];
                }

                if ($hasDesignCol && isset($varian['desain'])) {
                    $dataVarian['desain'] = $varian['desain'];
                }

                if ($hasColorCol && isset($varian['warna'])) {
                    $dataVarian['warna'] = $varian['warna'];
                }

                if ($hasSizeCol && isset($varian['ukuran'])) {
                    $dataVarian['ukuran'] = $varian['ukuran'];
                }

                if (!empty($varian['id_varian'])) {
                    $varianLama = DB::table($variantTable)
                        ->where($variantPk, $varian['id_varian'])
                        ->where($varFk, $id)
                        ->first();

                    if (!$varianLama) {
                        abort(422, 'Varian yang dikirim tidak sesuai dengan produk.');
                    }

                    DB::table($variantTable)
                        ->where($variantPk, $varian['id_varian'])
                        ->where($varFk, $id)
                        ->update($dataVarian);


                    $stokLama = (int) ($varianLama->{$stockCol} ?? 0);
                    $stokBaru = (int) $varian['stok'];

                    if ($stokLama !== $stokBaru) {
                        $selisih = abs($stokBaru - $stokLama);

                        if ($hasMovementTable) {
                            $payload = [
                                'product_variant_id' => $varian['id_varian'],
                                'quantity' => $selisih,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            if (Schema::hasColumn('stock_movements', 'user_id')) {
                                $payload['user_id'] = Auth::id();
                            }

                            if (Schema::hasColumn('stock_movements', 'type')) {
                                $payload['type'] = 'penyesuaian';
                            }

                            if (Schema::hasColumn('stock_movements', 'note')) {
                                $payload['note'] = 'Penyesuaian stok melalui edit produk';
                            }

                            DB::table('stock_movements')->insert($payload);
                        } elseif ($hasHistoryTable) {
                            DB::table('riwayat_stok')->insert([
                                'id_varian' => $varian['id_varian'],
                                'id_user' => Auth::id(),
                                'jenis' => 'penyesuaian',
                                'jumlah' => $selisih,
                                'stok_sebelum' => $stokLama,
                                'stok_sesudah' => $stokBaru,
                                'keterangan' => 'Penyesuaian stok melalui edit produk',
                                'created_at' => now(),
                            ]);
                        }
                    }
                } else {
                    $dataVarian[$varFk] = $id;
                    $dataVarian['created_at'] = now();

                    if (Schema::hasColumn($variantTable, 'stok_awal')) {
                        $dataVarian['stok_awal'] = (int) $varian['stok'];
                    }

                    $idVarianBaru = DB::table($variantTable)
                        ->insertGetId($dataVarian, $variantPk);

                    $stokBaru = (int) $varian['stok'];

                    if ($stokBaru > 0) {
                        if ($hasMovementTable) {
                            $payload = [
                                'product_variant_id' => $idVarianBaru,
                                'quantity' => $stokBaru,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            if (Schema::hasColumn('stock_movements', 'user_id')) {
                                $payload['user_id'] = Auth::id();
                            }

                            if (Schema::hasColumn('stock_movements', 'type')) {
                                $payload['type'] = 'masuk';
                            }

                            if (Schema::hasColumn('stock_movements', 'note')) {
                                $payload['note'] = 'Stok awal varian baru';
                            }

                            DB::table('stock_movements')->insert($payload);
                        } elseif ($hasHistoryTable) {
                            DB::table('riwayat_stok')->insert([
                                'id_varian' => $idVarianBaru,
                                'id_user' => Auth::id(),
                                'jenis' => 'masuk',
                                'jumlah' => $stokBaru,
                                'stok_sebelum' => 0,
                                'stok_sesudah' => $stokBaru,
                                'keterangan' => 'Stok awal varian baru',
                                'created_at' => now(),
                            ]);
                        }
                    }
                }
            }
        });

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $productTable = $this->resolveProductTable();
        $variantTable = $this->resolveVariantTable();
        $varFk = $this->resolveVariantFk($variantTable);
        $productPk = $this->resolveProductPrimaryKey($productTable);
        $variantPk = $this->resolveVariantPrimaryKey($variantTable);

        $produk = DB::table($productTable)
            ->where($productPk, $id)
            ->first();

        abort_unless($produk, 404);

        $idVarian = DB::table($variantTable)
            ->where($varFk, $id)
            ->pluck($variantPk);

        $dipakaiTransaksi = Schema::hasTable('detail_transaksi')
            && Schema::hasColumn('detail_transaksi', 'id_varian')
            ? DB::table('detail_transaksi')
                ->whereIn('id_varian', $idVarian)
                ->exists()
            : false;

        $dipakaiPesanan = Schema::hasTable('detail_pesanan')
            && Schema::hasColumn('detail_pesanan', 'id_varian')
            ? DB::table('detail_pesanan')
                ->whereIn('id_varian', $idVarian)
                ->exists()
            : false;

        $adaRiwayat = Schema::hasTable('riwayat_stok')
            && Schema::hasColumn('riwayat_stok', 'id_varian')
            ? DB::table('riwayat_stok')
                ->whereIn('id_varian', $idVarian)
                ->exists()
            : false;

        $adaStokMasuk = Schema::hasTable('stok_masuk')
            && Schema::hasColumn('stok_masuk', 'id_varian')
            ? DB::table('stok_masuk')
                ->whereIn('id_varian', $idVarian)
                ->exists()
            : false;

        $adaMovement = Schema::hasTable('stock_movements')
            && Schema::hasColumn('stock_movements', 'product_variant_id')
            ? DB::table('stock_movements')
                ->whereIn('product_variant_id', $idVarian)
                ->exists()
            : false;

        if (
            $dipakaiTransaksi
            || $dipakaiPesanan
            || $adaRiwayat
            || $adaStokMasuk
            || $adaMovement
        ) {
            return redirect()
                ->route('admin.produk.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi, pesanan, atau stok. Nonaktifkan produk jika tidak ingin menampilkannya lagi.'
                );
        }

        DB::transaction(function () use (
            $id,
            $idVarian,
            $productTable,
            $variantTable,
            $productPk,
            $variantPk
        ) {
            if ($idVarian->isNotEmpty()) {
                DB::table($variantTable)
                    ->whereIn($variantPk, $idVarian)
                    ->delete();
            }

            DB::table($productTable)
                ->where($productPk, $id)
                ->delete();
        });

        $prodImageCol = $this->resolveProductImageCol($productTable);
        $foto = $prodImageCol ? ($produk->{$prodImageCol} ?? null) : null;

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
} 