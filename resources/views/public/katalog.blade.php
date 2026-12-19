@extends('layouts.app')

@section('title', 'Katalog Produk — Endeisme')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-[#eeeeef] p-6 md:p-8 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#fff0f1] text-[#b42332] mb-2">
                    Katalog Endeisme
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#202020] tracking-tight">
                    Katalog Produk
                </h1>
                <p class="text-sm text-[#858585] mt-1">
                    Jelajahi koleksi produk Endeisme dan klik produk untuk melihat detail varian serta pemesanan WhatsApp.
                </p>
            </div>

            <form method="GET" action="{{ route('katalog') }}" class="flex flex-col sm:flex-row gap-2.5">
                @if(isset($kategori))
                    <select name="kategori"
                            class="rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-[#202020] focus:border-[#b42332] focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $kat)
                            @php
                                $idKat = $kat->id ?? $kat->id_kategori ?? '';
                                $namaKat = $kat->name ?? $kat->nama_kategori ?? 'Kategori';
                            @endphp
                            <option value="{{ $idKat }}" {{ (string) request('kategori') === (string) $idKat ? 'selected' : '' }}>
                                {{ $namaKat }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Cari nama produk..."
                       class="rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-[#202020] focus:border-[#b42332] focus:outline-none">

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#b42332] hover:bg-[#941b28] text-white text-sm font-bold transition cursor-pointer">
                    Filter
                </button>
            </form>
        </div>
    </div>

    @if($produk->isEmpty())
        <div class="bg-white border border-[#eeeeef] rounded-2xl p-12 text-center">
            <p class="text-base font-bold text-[#202020]">Produk tidak ditemukan</p>
            <p class="text-sm text-[#858585] mt-1">Coba kata kunci lain atau reset filter kategori.</p>
            <a href="{{ route('katalog') }}"
               class="inline-block mt-4 px-4 py-2 rounded-xl bg-[#202020] text-white text-xs font-bold">
                Tampilkan Semua Produk
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produk as $item)
                <x-product-card :produk="$item" />
            @endforeach
        </div>

        @if(method_exists($produk, 'links'))
            <div class="mt-8">
                {{ $produk->withQueryString()->links() }}
            </div>
        @endif
    @endif
</div>
@endsection