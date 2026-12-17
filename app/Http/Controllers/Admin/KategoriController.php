<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function resolveTable(): string
    {
        return Schema::hasTable('categories') ? 'categories' : 'kategori';
    }

    private function resolveNameCol(string $table): string
    {
        return Schema::hasColumn($table, 'name') ? 'name' : 'nama_kategori';
    }

    private function resolveDescCol(string $table): ?string
    {
        if (Schema::hasColumn($table, 'description')) {
            return 'description';
        }
        if (Schema::hasColumn($table, 'deskripsi')) {
            return 'deskripsi';
        }

        return null;
    }

    public function index(Request $request)
    {
        $table = $this->resolveTable();
        $nameCol = $this->resolveNameCol($table);
        $descCol = $this->resolveDescCol($table);
        $hasSlug = Schema::hasColumn($table, 'slug');
        $hasIsActive = Schema::hasColumn($table, 'is_active');
        $hasStatus = Schema::hasColumn($table, 'status');

        $kataKunci = trim((string) $request->input('kata_kunci', ''));

        $selects = [
            "{$table}.*",
            "{$table}.id as id_kategori",
            "{$table}.{$nameCol} as nama_kategori",
        ];

        if ($descCol) {
            $selects[] = "{$table}.{$descCol} as deskripsi";
        }

        $productTable = Schema::hasTable('products')
            ? 'products'
            : (Schema::hasTable('produk') ? 'produk' : null);

        $catFk = $productTable
            ? (Schema::hasColumn($productTable, 'category_id')
                ? 'category_id'
                : (Schema::hasColumn($productTable, 'id_kategori') ? 'id_kategori' : null))
            : null;

        $query = DB::table($table)->select($selects);

        if ($productTable && $catFk) {
            $query->selectSub(function ($sub) use ($productTable, $catFk, $table) {
                $sub->from($productTable)
                    ->selectRaw('COUNT(*)')
                    ->whereColumn("{$productTable}.{$catFk}", "{$table}.id");
            }, 'jumlah_produk');
        } else {
            $query->selectRaw('0 as jumlah_produk');
        }

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci, $table, $nameCol, $descCol, $hasSlug) {
                $q->where("{$table}.{$nameCol}", 'like', "%{$kataKunci}%");

                if ($descCol) {
                    $q->orWhere("{$table}.{$descCol}", 'like', "%{$kataKunci}%");
                }
                if ($hasSlug) {
                    $q->orWhere("{$table}.slug", 'like', "%{$kataKunci}%");
                }
            });
        }

        $kategori = $query
            ->orderBy("{$table}.{$nameCol}")
            ->paginate(10)
            ->withQueryString();

        $kategori->getCollection()->transform(function ($item) use ($hasIsActive, $hasStatus) {
            $item->id_kategori = $item->id ?? ($item->id_kategori ?? null);
            $item->nama_kategori = $item->nama_kategori ?? ($item->name ?? '-');
            $item->deskripsi = $item->deskripsi ?? ($item->description ?? '');
            $item->jumlah_produk = (int) ($item->jumlah_produk ?? 0);

            if ($hasStatus && isset($item->status)) {
                $item->status = (string) $item->status;
            } elseif ($hasIsActive) {
                $item->status = (int) ($item->is_active ?? 1) === 1 ? 'aktif' : 'nonaktif';
            } else {
                $item->status = 'aktif';
            }

            return $item;
        });

        $totalKategori = DB::table($table)->count();

        return view('admin.kategori.index', compact(
            'kategori',
            'totalKategori',
            'kataKunci'
        ));
    }

    public function store(Request $request)
    {
        $table = $this->resolveTable();
        $nameCol = $this->resolveNameCol($table);
        $descCol = $this->resolveDescCol($table);
        $hasSlug = Schema::hasColumn($table, 'slug');
        $hasIsActive = Schema::hasColumn($table, 'is_active');
        $hasStatus = Schema::hasColumn($table, 'status');

        $rules = [
            'nama_kategori' => "required|string|max:150|unique:{$table},{$nameCol}",
            'deskripsi' => 'nullable|string|max:500',
        ];

        if ($hasIsActive || $hasStatus) {
            $rules['status'] = 'nullable|in:aktif,nonaktif';
        }

        $validated = $request->validate($rules);

        $data = [
            $nameCol => $validated['nama_kategori'],
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if ($descCol) {
            $data[$descCol] = $validated['deskripsi'] ?? null;
        }
        if ($hasSlug) {
            $data['slug'] = Str::slug($validated['nama_kategori']);
        }
        if ($hasIsActive) {
            $data['is_active'] = ($validated['status'] ?? 'aktif') === 'nonaktif' ? 0 : 1;
        } elseif ($hasStatus) {
            $data['status'] = $validated['status'] ?? 'aktif';
        }

        DB::table($table)->insert($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $table = $this->resolveTable();
        $nameCol = $this->resolveNameCol($table);
        $descCol = $this->resolveDescCol($table);
        $hasSlug = Schema::hasColumn($table, 'slug');
        $hasIsActive = Schema::hasColumn($table, 'is_active');
        $hasStatus = Schema::hasColumn($table, 'status');

        $existing = DB::table($table)->where('id', $id)->first();
        abort_unless($existing, 404);

        $rules = [
            'nama_kategori' => [
                'required',
                'string',
                'max:150',
                Rule::unique($table, $nameCol)->ignore($id, 'id'),
            ],
            'deskripsi' => 'nullable|string|max:500',
        ];

        if ($hasIsActive || $hasStatus) {
            $rules['status'] = 'nullable|in:aktif,nonaktif';
        }

        $validated = $request->validate($rules);

        $data = [
            $nameCol => $validated['nama_kategori'],
            'updated_at' => now(),
        ];

        if ($descCol) {
            $data[$descCol] = $validated['deskripsi'] ?? null;
        }
        if ($hasSlug) {
            $data['slug'] = Str::slug($validated['nama_kategori']);
        }
        if ($hasIsActive && isset($validated['status'])) {
            $data['is_active'] = $validated['status'] === 'nonaktif' ? 0 : 1;
        } elseif ($hasStatus && isset($validated['status'])) {
            $data['status'] = $validated['status'];
        }

        DB::table($table)->where('id', $id)->update($data);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $table = $this->resolveTable();

        $existing = DB::table($table)->where('id', $id)->first();
        abort_unless($existing, 404);

        $productTable = Schema::hasTable('products') ? 'products' : (Schema::hasTable('produk') ? 'produk' : null);
        if ($productTable) {
            $catFk = Schema::hasColumn($productTable, 'category_id')
                ? 'category_id'
                : (Schema::hasColumn($productTable, 'id_kategori') ? 'id_kategori' : null);

            if ($catFk && DB::table($productTable)->where($catFk, $id)->exists()) {
                return redirect()
                    ->route('admin.kategori.index')
                    ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
            }
        }

        DB::table($table)->where('id', $id)->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}