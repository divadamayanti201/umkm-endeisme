<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    private function resolveStockColumn(string $variantTable): string
    {
        foreach (['stok_sisa', 'stock', 'quantity', 'qty', 'stok'] as $col) {
            if (Schema::hasColumn($variantTable, $col)) {
                return $col;
            }
        }

        return 'stok_sisa';
    }

    private function resolveVariantPriceColumn(string $variantTable): ?string
    {
        foreach (['harga', 'price'] as $col) {
            if (Schema::hasColumn($variantTable, $col)) {
                return $col;
            }
        }

        return null;
    }

    private function resolveVariantColorColumn(string $variantTable): ?string
    {
        foreach (['warna', 'color'] as $col) {
            if (Schema::hasColumn($variantTable, $col)) {
                return $col;
            }
        }

        return null;
    }

    private function resolveVariantSizeColumn(string $variantTable): ?string
    {
        foreach (['ukuran', 'size'] as $col) {
            if (Schema::hasColumn($variantTable, $col)) {
                return $col;
            }
        }

        return null;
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
        if (Schema::hasColumn($productTable, 'kode_produk')) {
            return 'kode_produk';
        }
        if (Schema::hasColumn($productTable, 'sku')) {
            return 'sku';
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

    private function resolveProductBackImageCol(string $productTable): ?string
    {
        if (Schema::hasColumn($productTable, 'back_image')) {
            return 'back_image';
        }
        if (Schema::hasColumn($productTable, 'foto_belakang')) {
            return 'foto_belakang';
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
            return ['is_active', in_array($statusInput, ['aktif', 'active', '1', 1, true], true) ? 1 : 0];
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

    private function generateUniqueSku(string $variantTable, int $idProduk, array $varian): string
    {
        $skuInput = trim((string) ($varian['sku'] ?? $varian['kode_varian'] ?? ''));

        if ($skuInput !== '') {
            $sku = strtoupper(Str::slug($skuInput, '-'));
        } else {
            $parts = [
                'END',
                $idProduk,
                $varian['warna'] ?? 'VAR',
                $varian['ukuran'] ?? 'ALL',
                Str::upper(Str::random(4)),
            ];
            $sku = strtoupper(Str::slug(implode('-', $parts), '-'));
        }

        if ($sku === '') {
            $sku = 'END-' . $idProduk . '-' . Str::upper(Str::random(6));
        }

        while (DB::table($variantTable)->where('sku', $sku)->exists()) {
            $sku .= '-' . Str::upper(Str::random(2));
        }

        return $sku;
    }

    private function computeReferencePrice(array $validated): float
    {
        if (isset($validated['harga']) && $validated['harga'] !== null && $validated['harga'] !== '') {
            return (float) $validated['harga'];
        }

        if (!empty($validated['varian'])) {
            $prices = collect($validated['varian'])
                ->pluck('harga')
                ->filter(fn ($v) => $v !== null && $v !== '')
                ->map(fn ($v) => (float) $v);

            if ($prices->isNotEmpty()) {
                return (float) $prices->min();
            }
        }

        return 0.0;
    }

    private function cleanupStoredFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    public function create()
    {
        $categoryTable = $this->resolveCategoryTable();
        $catNameCol = $this->resolveCategoryNameCol($categoryTable);

        $kategori = DB::table($categoryTable)
            ->select('*', 'id as id_kategori', "{$catNameCol} as nama_kategori")
            ->orderBy($catNameCol)
            ->get();

        return view('admin.produk.create', compact('kategori'));
    }

    public function index(Request $request)
    {
        $kataKunci = trim((string) $request->input('kata_kunci', ''));

        $productTable = $this->resolveProductTable();
        $categoryTable = $this->resolveCategoryTable();
        $variantTable = $this->resolveVariantTable();

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $prodBackImageCol = $this->resolveProductBackImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);
        $catNameCol = $this->resolveCategoryNameCol($categoryTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $stockCol = $this->resolveStockColumn($variantTable);
        $varPriceCol = $this->resolveVariantPriceColumn($variantTable);
        $varColorCol = $this->resolveVariantColorColumn($variantTable);
        $varSizeCol = $this->resolveVariantSizeColumn($variantTable);
        $varCodeCol = Schema::hasColumn($variantTable, 'sku')
            ? 'sku'
            : (Schema::hasColumn($variantTable, 'kode_varian') ? 'kode_varian' : null);
        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');
        $sizeOrderCol = $varSizeCol ?? 'id';

        $selects = [
            "{$productTable}.*",
            "{$productTable}.id as id_produk",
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
        if ($prodBackImageCol) {
            $selects[] = "{$productTable}.{$prodBackImageCol} as foto_belakang";
        }

        $query = DB::table($productTable)
            ->leftJoin($categoryTable, "{$productTable}.{$catFk}", '=', "{$categoryTable}.id")
            ->select($selects)
            ->selectSub(function ($q) use ($variantTable, $varFk, $productTable) {
                $q->from($variantTable)
                    ->selectRaw('COUNT(*)')
                    ->whereColumn("{$variantTable}.{$varFk}", "{$productTable}.id");
            }, 'total_varian')
            ->selectSub(function ($q) use ($variantTable, $varFk, $stockCol, $productTable) {
                $q->from($variantTable)
                    ->selectRaw("COALESCE(SUM({$stockCol}), 0)")
                    ->whereColumn("{$variantTable}.{$varFk}", "{$productTable}.id");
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
                $hasDesignCol,
                $varColorCol,
                $varSizeCol
            ) {
                $q->where("{$productTable}.{$prodNameCol}", 'like', "%{$kataKunci}%")
                    ->orWhere("{$categoryTable}.{$catNameCol}", 'like', "%{$kataKunci}%");

                if ($prodCodeCol) {
                    $q->orWhere("{$productTable}.{$prodCodeCol}", 'like', "%{$kataKunci}%");
                }

                if ($hasDesignCol || $varColorCol || $varSizeCol) {
                    $q->orWhereExists(function ($sub) use (
                        $kataKunci,
                        $variantTable,
                        $varFk,
                        $productTable,
                        $hasDesignCol,
                        $varColorCol,
                        $varSizeCol
                    ) {
                        $sub->select(DB::raw(1))
                            ->from($variantTable)
                            ->whereColumn("{$variantTable}.{$varFk}", "{$productTable}.id")
                            ->where(function ($v) use ($kataKunci, $hasDesignCol, $varColorCol, $varSizeCol) {
                                $first = true;
                                foreach (
                                    [
                                        $hasDesignCol ? 'desain' : null,
                                        $varColorCol,
                                        $varSizeCol,
                                    ] as $col
                                ) {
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

        $orderCol = Schema::hasColumn($productTable, 'created_at')
            ? "{$productTable}.created_at"
            : "{$productTable}.id";

        $produk = $query
            ->orderByDesc($orderCol)
            ->paginate(10)
            ->withQueryString();

        $idProduk = $produk->getCollection()->pluck('id');
        $varianPerProduk = $idProduk->isEmpty()
            ? collect()
            : DB::table($variantTable)
                ->whereIn($varFk, $idProduk)
                ->orderBy($sizeOrderCol)
                ->get()
                ->map(function ($v) use ($varFk, $stockCol, $varPriceCol, $varColorCol, $varSizeCol, $varCodeCol) {
                    $v->id_varian = $v->id ?? ($v->id_varian ?? null);
                    $v->id_produk = $v->{$varFk} ?? ($v->id_produk ?? null);
                    $v->stok = $v->{$stockCol} ?? ($v->stok ?? 0);
                    $v->harga = $varPriceCol ? ($v->{$varPriceCol} ?? ($v->harga ?? null)) : ($v->harga ?? null);
                    $v->kode_varian = $varCodeCol ? ($v->{$varCodeCol} ?? null) : ($v->kode_varian ?? null);
                    $v->desain = $v->desain ?? '-';
                    $v->warna = $varColorCol ? ($v->{$varColorCol} ?? '-') : ($v->warna ?? '-');
                    $v->ukuran = $varSizeCol ? ($v->{$varSizeCol} ?? '-') : ($v->ukuran ?? '-');
                    return $v;
                })
                ->groupBy('id_produk');

        $galeriPerProduk = (!$idProduk->isEmpty() && Schema::hasTable('product_images'))
            ? DB::table('product_images')
                ->whereIn('product_id', $idProduk)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('product_id')
            : collect();

        $produk->getCollection()->transform(function ($item) use ($varianPerProduk, $galeriPerProduk) {
            $item->id_produk = $item->id ?? ($item->id_produk ?? null);
            $item->kode_produk = $item->kode_produk ?? ($item->sku ?? ($item->code ?? '-'));
            $item->foto = $item->foto ?? ($item->image ?? null);
            $item->foto_belakang = $item->foto_belakang ?? ($item->back_image ?? null);
            $item->deskripsi = $item->deskripsi ?? ($item->description ?? '');
            $item->status = $this->normalizeStatusForView($item);
            $item->daftar_varian = $varianPerProduk->get($item->id_produk, collect());
            $item->galeri_foto = $galeriPerProduk->get($item->id_produk, collect());

            return $item;
        });

        $totalProduk = DB::table($productTable)->count();
        $totalKategori = DB::table($categoryTable)->count();
        $totalVarian = DB::table($variantTable)->count();
        $kategori = DB::table($categoryTable)
            ->select('*', 'id as id_kategori', "{$catNameCol} as nama_kategori")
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

    public function store(Request $request)
    {
        $productTable = $this->resolveProductTable();
        $categoryTable = $this->resolveCategoryTable();
        $variantTable = $this->resolveVariantTable();

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $prodBackImageCol = $this->resolveProductBackImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $stockCol = $this->resolveStockColumn($variantTable);
        $varPriceCol = $this->resolveVariantPriceColumn($variantTable);
        $varColorCol = $this->resolveVariantColorColumn($variantTable);
        $varSizeCol = $this->resolveVariantSizeColumn($variantTable);
        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');
        $hasInitialStockCol = Schema::hasColumn($variantTable, 'stok_awal');

        $isCategoryRequired = Schema::hasColumn($productTable, $catFk);

        $rules = [
            'nama_produk' => 'required|string|max:255',
            'id_kategori' => ($isCategoryRequired ? 'required' : 'nullable') . "|exists:{$categoryTable},id",
            'harga' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'foto_belakang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:aktif,nonaktif',
            'varian' => 'required|array|min:1',
            'varian.*.harga' => 'nullable|numeric|min:0',
            'varian.*.stok' => 'required|integer|min:0',
        ];

        if ($prodCodeCol) {
            $rules['kode_produk'] = "nullable|string|max:100|unique:{$productTable},{$prodCodeCol}";
        }
        if ($hasDesignCol) {
            $rules['varian.*.desain'] = 'nullable|string|max:100';
        }
        if ($varColorCol) {
            $rules['varian.*.warna'] = 'required|string|max:100';
        }
        if ($varSizeCol) {
            $rules['varian.*.ukuran'] = 'required|string|max:30';
        }

        $validated = $request->validate($rules, [
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori produk tidak valid.',
            'varian.required' => 'Minimal tambahkan 1 varian produk.',
            'varian.*.warna.required' => 'Warna pada setiap varian wajib diisi.',
            'varian.*.ukuran.required' => 'Ukuran pada setiap varian wajib dipilih.',
            'varian.*.stok.required' => 'Stok pada setiap varian wajib diisi.',
        ]);

        $newlyStoredFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$newlyStoredFiles,
                $productTable,
                $variantTable,
                $prodNameCol,
                $prodCodeCol,
                $prodPriceCol,
                $prodDescCol,
                $prodImageCol,
                $prodBackImageCol,
                $catFk,
                $varFk,
                $stockCol,
                $varPriceCol,
                $varColorCol,
                $varSizeCol,
                $hasDesignCol,
                $hasInitialStockCol
            ) {
                $uploadedImages = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('produk', 'public');
                        $uploadedImages[] = $path;
                        $newlyStoredFiles[] = $path;
                    }
                }

                $fotoPath = null;
                if ($request->hasFile('foto')) {
                    $fotoPath = $request->file('foto')->store('produk', 'public');
                    $newlyStoredFiles[] = $fotoPath;
                } elseif (!empty($uploadedImages[0])) {
                    $fotoPath = $uploadedImages[0];
                }

                $fotoBelakangPath = null;
                if ($request->hasFile('foto_belakang')) {
                    $fotoBelakangPath = $request->file('foto_belakang')->store('produk', 'public');
                    $newlyStoredFiles[] = $fotoBelakangPath;
                } elseif (!empty($uploadedImages[1])) {
                    $fotoBelakangPath = $uploadedImages[1];
                }

                [$statusCol, $statusVal] = $this->normalizeStatusForDb($productTable, $validated['status']);
                $hargaAcuan = $this->computeReferencePrice($validated);

                $dataProduk = [
                    $prodNameCol => $validated['nama_produk'],
                    $prodPriceCol => $hargaAcuan,
                    $statusCol => $statusVal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn($productTable, $catFk) && !empty($validated['id_kategori'])) {
                    $dataProduk[$catFk] = $validated['id_kategori'];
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
                if ($prodBackImageCol && $fotoBelakangPath) {
                    $dataProduk[$prodBackImageCol] = $fotoBelakangPath;
                }

                if (Schema::hasColumn($productTable, 'slug')) {
                    $baseSlug = Str::slug($validated['nama_produk']) ?: 'produk-endeisme';
                    $slug = $baseSlug;
                    $counter = 1;

                    while (DB::table($productTable)->where('slug', $slug)->exists()) {
                        $slug = $baseSlug . '-' . $counter++;
                    }

                    $dataProduk['slug'] = $slug;
                }

                $idProduk = (int) DB::table($productTable)->insertGetId($dataProduk);

                if (!empty($uploadedImages) && Schema::hasTable('product_images')) {
                    foreach ($uploadedImages as $idx => $path) {
                        DB::table('product_images')->insert([
                            'product_id' => $idProduk,
                            'path' => $path,
                            'sort_order' => $idx + 1,
                            'is_primary' => $idx === 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                foreach ($validated['varian'] as $varian) {
                    $dataVarian = [
                        $varFk => $idProduk,
                        $stockCol => (int) $varian['stok'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if ($varPriceCol) {
                        $hargaVarian = (isset($varian['harga']) && $varian['harga'] !== null && $varian['harga'] !== '')
                            ? (float) $varian['harga']
                            : $hargaAcuan;
                        $dataVarian[$varPriceCol] = $hargaVarian;
                    }
                    if ($hasInitialStockCol) {
                        $dataVarian['stok_awal'] = (int) $varian['stok'];
                    }
                    if ($hasDesignCol) {
                        $dataVarian['desain'] = trim((string) ($varian['desain'] ?? '')) !== ''
                            ? trim((string) $varian['desain'])
                            : '-';
                    }
                    if ($varColorCol && isset($varian['warna'])) {
                        $dataVarian[$varColorCol] = trim((string) $varian['warna']);
                    }
                    if ($varSizeCol && isset($varian['ukuran'])) {
                        $dataVarian[$varSizeCol] = trim((string) $varian['ukuran']);
                    }
                    if (Schema::hasColumn($variantTable, 'sku')) {
                        $dataVarian['sku'] = $this->generateUniqueSku($variantTable, $idProduk, $varian);
                    }

                    DB::table($variantTable)->insert($dataVarian);
                }
            });
        } catch (\Throwable $e) {
            $this->cleanupStoredFiles($newlyStoredFiles);
            throw $e;
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk dan seluruh variannya berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $productTable = $this->resolveProductTable();
        $categoryTable = $this->resolveCategoryTable();
        $variantTable = $this->resolveVariantTable();

        $produk = DB::table($productTable)->where('id', $id)->first();
        abort_unless($produk, 404);

        $prodNameCol = $this->resolveProductNameCol($productTable);
        $prodCodeCol = $this->resolveProductCodeCol($productTable);
        $prodPriceCol = $this->resolveProductPriceCol($productTable);
        $prodDescCol = $this->resolveProductDescCol($productTable);
        $prodImageCol = $this->resolveProductImageCol($productTable);
        $prodBackImageCol = $this->resolveProductBackImageCol($productTable);
        $catFk = $this->resolveCategoryFk($productTable);

        $varFk = $this->resolveVariantFk($variantTable);
        $stockCol = $this->resolveStockColumn($variantTable);
        $varPriceCol = $this->resolveVariantPriceColumn($variantTable);
        $varColorCol = $this->resolveVariantColorColumn($variantTable);
        $varSizeCol = $this->resolveVariantSizeColumn($variantTable);
        $hasDesignCol = Schema::hasColumn($variantTable, 'desain');

        $isCategoryRequired = Schema::hasColumn($productTable, $catFk);

        $rules = [
            'nama_produk' => 'required|string|max:255',
            'id_kategori' => ($isCategoryRequired ? 'required' : 'nullable') . "|exists:{$categoryTable},id",
            'harga' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'foto_belakang' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'required|in:aktif,nonaktif',
            'varian' => 'required|array|min:1',
            'varian.*.id_varian' => 'nullable|integer',
            'varian.*.harga' => 'nullable|numeric|min:0',
            'varian.*.stok' => 'required|integer|min:0',
        ];

        if ($prodCodeCol) {
            $rules['kode_produk'] = [
                'nullable',
                'string',
                'max:100',
                Rule::unique($productTable, $prodCodeCol)->ignore($id, 'id'),
            ];
        }
        if ($hasDesignCol) {
            $rules['varian.*.desain'] = 'nullable|string|max:100';
        }
        if ($varColorCol) {
            $rules['varian.*.warna'] = 'required|string|max:100';
        }
        if ($varSizeCol) {
            $rules['varian.*.ukuran'] = 'required|string|max:30';
        }

        $validated = $request->validate($rules, [
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'id_kategori.exists' => 'Kategori produk tidak valid.',
            'varian.required' => 'Minimal tambahkan 1 varian produk.',
            'varian.*.warna.required' => 'Warna pada setiap varian wajib diisi.',
            'varian.*.ukuran.required' => 'Ukuran pada setiap varian wajib dipilih.',
            'varian.*.stok.required' => 'Stok pada setiap varian wajib diisi.',
        ]);

        $fotoBaru = null;
        $fotoLama = $prodImageCol ? ($produk->{$prodImageCol} ?? null) : null;

        $fotoBelakangBaru = null;
        $fotoBelakangLama = $prodBackImageCol ? ($produk->{$prodBackImageCol} ?? null) : null;

        $newlyStoredFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $id,
                &$fotoBaru,
                &$fotoBelakangBaru,
                &$newlyStoredFiles,
                $productTable,
                $variantTable,
                $prodNameCol,
                $prodCodeCol,
                $prodPriceCol,
                $prodDescCol,
                $prodImageCol,
                $prodBackImageCol,
                $catFk,
                $varFk,
                $stockCol,
                $varPriceCol,
                $varColorCol,
                $varSizeCol,
                $hasDesignCol
            ) {
                $uploadedImages = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('produk', 'public');
                        $uploadedImages[] = $path;
                        $newlyStoredFiles[] = $path;
                    }
                }

                [$statusCol, $statusVal] = $this->normalizeStatusForDb($productTable, $validated['status']);
                $hargaAcuan = $this->computeReferencePrice($validated);

                $dataProduk = [
                    $prodNameCol => $validated['nama_produk'],
                    $prodPriceCol => $hargaAcuan,
                    $statusCol => $statusVal,
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn($productTable, $catFk) && !empty($validated['id_kategori'])) {
                    $dataProduk[$catFk] = $validated['id_kategori'];
                }
                if ($prodCodeCol) {
                    $dataProduk[$prodCodeCol] = $validated['kode_produk'] ?? null;
                }
                if ($prodDescCol) {
                    $dataProduk[$prodDescCol] = $validated['deskripsi'] ?? null;
                }
                if ($request->hasFile('foto')) {
                    $fotoBaru = $request->file('foto')->store('produk', 'public');
                    $newlyStoredFiles[] = $fotoBaru;
                    if ($prodImageCol) {
                        $dataProduk[$prodImageCol] = $fotoBaru;
                    }
                }
                if ($request->hasFile('foto_belakang')) {
                    $fotoBelakangBaru = $request->file('foto_belakang')->store('produk', 'public');
                    $newlyStoredFiles[] = $fotoBelakangBaru;
                    if ($prodBackImageCol) {
                        $dataProduk[$prodBackImageCol] = $fotoBelakangBaru;
                    }
                }

                DB::table($productTable)->where('id', $id)->update($dataProduk);

                if (!empty($uploadedImages) && Schema::hasTable('product_images')) {
                    $maxOrder = (int) DB::table('product_images')->where('product_id', $id)->max('sort_order');
                    foreach ($uploadedImages as $idx => $path) {
                        DB::table('product_images')->insert([
                            'product_id' => $id,
                            'path' => $path,
                            'sort_order' => $maxOrder + $idx + 1,
                            'is_primary' => false,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                $hasMovementTable = Schema::hasTable('stock_movements');
                $movementNoteCol = $hasMovementTable
                    ? (Schema::hasColumn('stock_movements', 'notes') ? 'notes' : (Schema::hasColumn('stock_movements', 'note') ? 'note' : null))
                    : null;
                $hasHistoryTable = Schema::hasTable('riwayat_stok');

                foreach ($validated['varian'] as $varian) {
                    $dataVarian = [
                        $stockCol => (int) $varian['stok'],
                        'updated_at' => now(),
                    ];

                    if ($varPriceCol && isset($varian['harga']) && $varian['harga'] !== null && $varian['harga'] !== '') {
                        $dataVarian[$varPriceCol] = (float) $varian['harga'];
                    }
                    if ($hasDesignCol) {
                        $dataVarian['desain'] = trim((string) ($varian['desain'] ?? '')) !== ''
                            ? trim((string) $varian['desain'])
                            : '-';
                    }
                    if ($varColorCol && isset($varian['warna'])) {
                        $dataVarian[$varColorCol] = trim((string) $varian['warna']);
                    }
                    if ($varSizeCol && isset($varian['ukuran'])) {
                        $dataVarian[$varSizeCol] = trim((string) $varian['ukuran']);
                    }

                    if (!empty($varian['id_varian'])) {
                        $varianLama = DB::table($variantTable)
                            ->where('id', $varian['id_varian'])
                            ->where($varFk, $id)
                            ->first();

                        if (!$varianLama) {
                            abort(422, 'Varian yang dikirim tidak sesuai dengan produk.');
                        }

                        DB::table($variantTable)
                            ->where('id', $varian['id_varian'])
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
                                if ($movementNoteCol) {
                                    $payload[$movementNoteCol] = 'Penyesuaian stok melalui edit produk';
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
                        if ($varPriceCol && !array_key_exists($varPriceCol, $dataVarian)) {
                            $dataVarian[$varPriceCol] = $hargaAcuan;
                        }
                        if (Schema::hasColumn($variantTable, 'stok_awal')) {
                            $dataVarian['stok_awal'] = (int) $varian['stok'];
                        }
                        if (Schema::hasColumn($variantTable, 'sku')) {
                            $dataVarian['sku'] = $this->generateUniqueSku($variantTable, (int) $id, $varian);
                        }

                        $idVarianBaru = DB::table($variantTable)->insertGetId($dataVarian);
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
                                if ($movementNoteCol) {
                                    $payload[$movementNoteCol] = 'Stok awal varian baru';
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
        } catch (\Throwable $e) {
            $this->cleanupStoredFiles($newlyStoredFiles);
            throw $e;
        }

        if ($fotoBaru && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }
        if ($fotoBelakangBaru && $fotoBelakangLama) {
            Storage::disk('public')->delete($fotoBelakangLama);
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

        $produk = DB::table($productTable)->where('id', $id)->first();
        abort_unless($produk, 404);

        $idVarian = DB::table($variantTable)->where($varFk, $id)->pluck('id');

        if ($idVarian->isNotEmpty()) {
            $dipakaiTransaksi = Schema::hasTable('detail_transaksi') && Schema::hasColumn('detail_transaksi', 'id_varian')
                ? DB::table('detail_transaksi')->whereIn('id_varian', $idVarian)->exists()
                : false;

            $dipakaiPesanan = Schema::hasTable('detail_pesanan') && Schema::hasColumn('detail_pesanan', 'id_varian')
                ? DB::table('detail_pesanan')->whereIn('id_varian', $idVarian)->exists()
                : false;

            $adaRiwayat = Schema::hasTable('riwayat_stok') && Schema::hasColumn('riwayat_stok', 'id_varian')
                ? DB::table('riwayat_stok')->whereIn('id_varian', $idVarian)->exists()
                : false;

            $adaStokMasuk = Schema::hasTable('stok_masuk') && Schema::hasColumn('stok_masuk', 'id_varian')
                ? DB::table('stok_masuk')->whereIn('id_varian', $idVarian)->exists()
                : false;

            $adaMovement = Schema::hasTable('stock_movements') && Schema::hasColumn('stock_movements', 'product_variant_id')
                ? DB::table('stock_movements')->whereIn('product_variant_id', $idVarian)->exists()
                : false;

            if ($dipakaiTransaksi || $dipakaiPesanan || $adaRiwayat || $adaStokMasuk || $adaMovement) {
                return redirect()
                    ->route('admin.produk.index')
                    ->with(
                        'error',
                        'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi, pesanan, atau stok. Nonaktifkan produk jika tidak ingin menampilkannya lagi.'
                    );
            }
        }

        $galeriPaths = Schema::hasTable('product_images')
            ? DB::table('product_images')->where('product_id', $id)->pluck('path')
            : collect();

        DB::transaction(function () use ($id, $idVarian, $productTable, $variantTable) {
            if (Schema::hasTable('product_images')) {
                DB::table('product_images')->where('product_id', $id)->delete();
            }
            if ($idVarian->isNotEmpty()) {
                DB::table($variantTable)->whereIn('id', $idVarian)->delete();
            }
            DB::table($productTable)->where('id', $id)->delete();
        });

        foreach ($galeriPaths as $path) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        }

        $prodImageCol = $this->resolveProductImageCol($productTable);
        $foto = $prodImageCol ? ($produk->{$prodImageCol} ?? null) : null;
        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        $prodBackImageCol = $this->resolveProductBackImageCol($productTable);
        $fotoBelakang = $prodBackImageCol ? ($produk->{$prodBackImageCol} ?? null) : null;
        if ($fotoBelakang) {
            Storage::disk('public')->delete($fotoBelakang);
        }

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}