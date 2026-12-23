<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function getTable(array $tables): ?string
    {
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    private function getColumn(string $table, array $columns): ?string
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }

    public function rules(): array
    {
        $productTable = $this->getTable(['products', 'produk']);
        $categoryTable = $this->getTable(['categories', 'kategori']);
        $variantTable = $this->getTable(['product_variants', 'varian_produk']);

        $rules = [
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'varian' => ['required', 'array', 'min:1'],
            'varian.*.id_varian' => ['nullable', 'integer'],
            'varian.*.stok' => ['required', 'integer', 'min:0'],
        ];

        if ($categoryTable) {
            $categoryPk = $this->getColumn($categoryTable, ['id', 'id_kategori']);

            if ($categoryPk) {
                $rules['id_kategori'] = [
                    'nullable',
                    Rule::exists($categoryTable, $categoryPk),
                ];
            }
        }

        $productId = $this->route('id');

        if ($productTable) {
            $productPk = $this->getColumn($productTable, ['id', 'id_produk']);
            $productCodeCol = $this->getColumn($productTable, ['sku', 'kode_produk']);

            if ($productCodeCol && $productPk) {
                $rules['kode_produk'] = [
                    'nullable',
                    'string',
                    'max:100',
                    Rule::unique($productTable, $productCodeCol)
                        ->ignore($productId, $productPk),
                ];
            }
        }

        if ($variantTable) {
            $variantCodeCol = $this->getColumn(
                $variantTable,
                ['sku', 'code_varian', 'kode_varian']
            );

            if ($variantCodeCol) {
                $rules['varian.*.code_varian'] = [
                    'required',
                    'string',
                    'max:100',
                    'distinct',
                ];
            }

            foreach ([
                'desain' => ['desain', 100],
                'warna' => ['warna', 100],
                'ukuran' => ['ukuran', 30],
            ] as $field => [$column, $max]) {
                if (Schema::hasColumn($variantTable, $column)) {
                    $rules["varian.*.$field"] = [
                        'required',
                        'string',
                        "max:$max",
                    ];
                }
            }
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $variantTable = $this->getTable(['product_variants', 'varian_produk']);

                if (!$variantTable) {
                    return;
                }

                $variantPk = $this->getColumn($variantTable, ['id', 'id_varian']);
                $variantFk = $this->getColumn($variantTable, ['product_id', 'id_produk']);
                $variantCodeCol = $this->getColumn(
                    $variantTable,
                    ['sku', 'code_varian', 'kode_varian']
                );

                if (!$variantPk || !$variantFk) {
                    return;
                }

                $productId = $this->route('id');
                $variants = $this->input('varian', []);

                if (!is_array($variants)) {
                    return;
                }

                foreach ($variants as $index => $variant) {
                    if (!is_array($variant)) {
                        continue;
                    }

                    $variantId = $variant['id_varian'] ?? null;
                    $ownedVariantId = null;

                    if ($variantId !== null && $variantId !== '') {
                        $ownedVariant = DB::table($variantTable)
                            ->where($variantPk, $variantId)
                            ->where($variantFk, $productId)
                            ->first();

                        if (!$ownedVariant) {
                            $validator->errors()->add(
                                "varian.$index.id_varian",
                                'Varian tidak sesuai dengan produk yang sedang diubah.'
                            );
                        } else {
                            $ownedVariantId = $variantId;
                        }
                    }

                    if ($variantCodeCol && !empty($variant['code_varian'])) {
                        $query = DB::table($variantTable)
                            ->where($variantCodeCol, $variant['code_varian']);

                        if ($ownedVariantId !== null) {
                            $query->where($variantPk, '!=', $ownedVariantId);
                        }

                        if ($query->exists()) {
                            $validator->errors()->add(
                                "varian.$index.code_varian",
                                'SKU sudah digunakan oleh varian lain.'
                            );
                        }
                    }
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.string' => 'Nama produk harus berupa teks.',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter.',

            'id_kategori.exists' => 'Kategori yang dipilih tidak ditemukan.',

            'kode_produk.string' => 'Kode produk harus berupa teks.',
            'kode_produk.max' => 'Kode produk maksimal 100 karakter.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',

            'harga.required' => 'Harga produk wajib diisi.',
            'harga.numeric' => 'Harga produk harus berupa angka.',
            'harga.min' => 'Harga produk tidak boleh kurang dari 0.',

            'deskripsi.string' => 'Deskripsi harus berupa teks.',

            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',

            'status.required' => 'Status produk wajib dipilih.',
            'status.in' => 'Status produk hanya boleh aktif atau nonaktif.',

            'varian.required' => 'Minimal harus ada satu varian produk.',
            'varian.array' => 'Format data varian tidak valid.',
            'varian.min' => 'Minimal harus ada satu varian produk.',

            'varian.*.id_varian.integer' => 'ID varian tidak valid.',

            'varian.*.code_varian.required' => 'SKU varian wajib diisi.',
            'varian.*.code_varian.string' => 'SKU varian harus berupa teks.',
            'varian.*.code_varian.max' => 'SKU varian maksimal 100 karakter.',
            'varian.*.code_varian.distinct' => 'SKU tidak boleh sama dalam satu produk.',

            'varian.*.stok.required' => 'Stok varian wajib diisi.',
            'varian.*.stok.integer' => 'Stok varian harus berupa bilangan bulat.',
            'varian.*.stok.min' => 'Stok varian tidak boleh kurang dari 0.',

            'varian.*.desain.required' => 'Desain varian wajib diisi.',
            'varian.*.desain.max' => 'Desain varian maksimal 100 karakter.',
            'varian.*.warna.required' => 'Warna varian wajib diisi.',
            'varian.*.warna.max' => 'Warna varian maksimal 100 karakter.',
            'varian.*.ukuran.required' => 'Ukuran varian wajib diisi.',
            'varian.*.ukuran.max' => 'Ukuran varian maksimal 30 karakter.',
        ];
    }
}