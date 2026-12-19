@props(['produk'])

@php
    $namaProduk = $produk->name ?? $produk->nama_produk ?? 'Produk Endeisme';
    $hargaNilai = (float) ($produk->price ?? $produk->harga ?? 0);
    $deskripsiProduk = $produk->description ?? $produk->deskripsi ?? 'Produk khas Endeisme dengan pilihan desain, warna, dan ukuran.';
    $fotoProduk = $produk->image ?? $produk->foto ?? null;
    $namaKategori = $produk->category->name
        ?? $produk->category?->nama_kategori
        ?? $produk->kategori?->name
        ?? $produk->kategori?->nama_kategori
        ?? null;

    $daftarVarian = collect($produk->variants ?? $produk->varian ?? []);
    $totalStok = $daftarVarian->sum(function ($item) {
        return (int) ($item->stok_sisa ?? $item->stok ?? $item->stock ?? 0);
    });

    $jumlahVarian = $daftarVarian->count();
@endphp

<div class="group bg-white rounded-2xl border border-[#eeeeef] hover:border-[#e5a5aa] overflow-hidden shadow-xs hover:shadow-lg transition-all duration-200 flex flex-col">
    <a href="{{ route('katalog.detail', $produk->id ?? $produk->getKey()) }}"
       class="aspect-square bg-[#f7f7f8] overflow-hidden relative block">
        @if(!empty($fotoProduk))
            <img src="{{ asset('storage/' . ltrim($fotoProduk, '/')) }}"
                 alt="{{ $namaProduk }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-[#858585] text-sm">
                Tidak ada foto
            </div>
        @endif

        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 pointer-events-none">
            @if(!empty($namaKategori))
                <span class="bg-white/95 backdrop-blur-xs text-[#202020] text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs border border-[#eeeeef]">
                    {{ $namaKategori }}
                </span>
            @endif

            @if($jumlahVarian > 0)
                <span class="ml-auto bg-[#202020]/85 text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">
                    {{ $jumlahVarian }} varian
                </span>
            @endif
        </div>
    </a>

    <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
            <a href="{{ route('katalog.detail', $produk->id ?? $produk->getKey()) }}">
                <h3 class="font-bold text-sm text-[#202020] group-hover:text-[#b42332] transition line-clamp-1">
                    {{ $namaProduk }}
                </h3>
            </a>
            <p class="text-xs text-[#858585] mt-1 line-clamp-2 leading-relaxed">
                {{ $deskripsiProduk }}
            </p>
        </div>

        <div class="mt-4 pt-3 border-t border-[#f2f2f3]">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="font-extrabold text-base text-[#b42332]">
                    Rp {{ number_format($hargaNilai, 0, ',', '.') }}
                </span>
                <span class="text-[11px] font-semibold {{ $totalStok > 0 ? 'text-emerald-700 bg-emerald-50 border border-emerald-200/70' : 'text-rose-700 bg-rose-50 border border-rose-200/70' }} px-2.5 py-0.5 rounded-full">
                    {{ $totalStok > 0 ? 'Stok: ' . $totalStok : 'Stok Habis' }}
                </span>
            </div>

            <a href="{{ route('katalog.detail', $produk->id ?? $produk->getKey()) }}"
               class="block w-full text-center py-2.5 px-3 rounded-xl bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition cursor-pointer">
                Pilih Varian &amp; Pesan
            </a>
        </div>
    </div>
</div>