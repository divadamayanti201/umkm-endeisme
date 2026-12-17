@props(['produk'])

@php
    $totalStok = $produk->varian->sum('stok');
@endphp

<div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
    <div class="aspect-square bg-stone-100 overflow-hidden relative">
        @if($produk->foto)
            <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-stone-400 text-sm">
                Tidak ada foto
            </div>
        @endif

        @if($produk->kategori)
            <span class="absolute top-2.5 left-2.5 bg-white/90 text-stone-700 text-xs font-medium px-2.5 py-1 rounded-full">
                {{ $produk->kategori->nama_kategori }}
            </span>
        @endif
    </div>

    <div class="p-4 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="font-semibold text-stone-900 line-clamp-1">{{ $produk->nama_produk }}</h3>
            <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $produk->deskripsi ?? 'Produk khas Endeisme dengan pilihan desain, warna, dan ukuran.' }}</p>
        </div>

        <div class="mt-4 pt-3 border-t border-stone-100">
            <div class="flex items-center justify-between mb-3">
                <span class="font-bold text-amber-800">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                <span class="text-xs {{ $totalStok > 0 ? 'text-emerald-700 bg-emerald-50' : 'text-red-700 bg-red-50' }} px-2 py-0.5 rounded">
                    {{ $totalStok > 0 ? 'Stok: ' . $totalStok : 'Habis' }}
                </span>
            </div>

            <a href="{{ route('katalog.detail', $produk->id_produk) }}"
               class="block w-full text-center py-2 px-3 rounded-lg bg-stone-900 text-white text-xs font-medium hover:bg-amber-800 transition">
                Lihat Detail & Pesan
            </a>
        </div>
    </div>
</div>