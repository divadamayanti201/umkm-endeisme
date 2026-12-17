@extends('layouts.app')

@php
    $namaProduk = $produk->nama_produk ?? 'Produk Endeisme';
    $hargaNilai = (float) ($produk->harga ?? $produk->harga_jual ?? 0);
    $hargaFormat = 'Rp ' . number_format($hargaNilai, 0, ',', '.');
    $waNumber = '6285333090041';
@endphp

@section('title', $namaProduk . ' — Endeisme')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ route('katalog') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#858585] hover:text-[#b42332] transition">
            ← Kembali ke Katalog
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#eeeeef] p-6 md:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="aspect-square rounded-2xl bg-[#f7f7f8] overflow-hidden border border-[#eeeeef]">
            @if(!empty($produk->foto))
                <img src="{{ asset('storage/' . $produk->foto) }}"
                     alt="{{ $namaProduk }}"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-sm text-[#858585]">
                    Foto produk belum tersedia
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fff0f1] text-[#b42332]">
                        {{ $produk->nama_kategori ?? 'Koleksi Endeisme' }}
                    </span>
                    @if(!empty($produk->kode_produk))
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-[#f7f7f8] text-[#858585]">
                            Kode: {{ $produk->kode_produk }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold text-[#202020] tracking-tight">
                    {{ $namaProduk }}
                </h1>

                <div class="mt-3 text-2xl font-extrabold text-[#b42332]">
                    {{ $hargaFormat }}
                </div>

                @if(!empty($produk->deskripsi))
                    <div class="mt-5 pt-5 border-t border-[#f0f0f0]">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#858585] mb-2">
                            Deskripsi Produk
                        </h2>
                        <p class="text-sm text-[#292929] leading-relaxed whitespace-pre-line">
                            {{ $produk->deskripsi }}
                        </p>
                    </div>
                @endif

                @if(isset($varian) && $varian->isNotEmpty())
                    <div class="mt-6 pt-5 border-t border-[#f0f0f0]">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#858585] mb-3">
                            Pilih Varian
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($varian as $index => $v)
                                @php
                                    $labelVarian = trim(collect([$v->desain ?? null, $v->warna ?? null, $v->ukuran ?? null])->filter()->implode(' • ')) ?: 'Varian #' . ($index + 1);
                                    $stokVarian = (int) ($v->stok ?? 0);
                                @endphp
                                <button type="button"
                                        data-varian="{{ $labelVarian }}"
                                        @if($stokVarian <= 0) disabled @endif
                                        class="varian-btn text-left p-3 rounded-xl border text-xs transition {{ $index === 0 && $stokVarian > 0 ? 'border-[#b42332] bg-[#fff0f1] text-[#202020] font-semibold' : 'border-stone-200 bg-white text-[#292929]' }} {{ $stokVarian <= 0 ? 'opacity-50 cursor-not-allowed' : 'hover:border-[#b42332] cursor-pointer' }}">
                                    <div class="font-bold">{{ $labelVarian }}</div>
                                    <div class="mt-1 text-[11px] {{ $stokVarian > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $stokVarian > 0 ? 'Stok: ' . $stokVarian : 'Stok habis' }}
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-8 pt-6 border-t border-[#f0f0f0]">
                @php
                    $pesanAwal = rawurlencode("Halo Endeisme, saya ingin memesan:\n• Produk: {$namaProduk}\n• Harga: {$hargaFormat}");
                @endphp
                <a id="btn-wa-order"
                   href="https://wa.me/{{ $waNumber }}?text={{ $pesanAwal }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#202020] hover:bg-[#b42332] text-white text-sm font-bold transition">
                    <span>Pesan via WhatsApp (0853-3309-0041)</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const waBtn = document.getElementById('btn-wa-order');
        const buttons = document.querySelectorAll('.varian-btn:not([disabled])');
        if (!waBtn || buttons.length === 0) return;

        const waNumber = '{{ $waNumber }}';
        const namaProduk = @json($namaProduk);
        const hargaFormat = @json($hargaFormat);

        function updateWaLink(varianText) {
            const text = `Halo Endeisme, saya ingin memesan:\n• Produk: ${namaProduk}\n• Varian: ${varianText}\n• Harga: ${hargaFormat}`;
            waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
        }

        const firstActive = buttons[0];
        if (firstActive && firstActive.dataset.varian) {
            updateWaLink(firstActive.dataset.varian);
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                buttons.forEach(b => {
                    b.classList.remove('border-[#b42332]', 'bg-[#fff0f1]', 'font-semibold');
                    b.classList.add('border-stone-200', 'bg-white');
                });
                this.classList.remove('border-stone-200', 'bg-white');
                this.classList.add('border-[#b42332]', 'bg-[#fff0f1]', 'font-semibold');
                updateWaLink(this.dataset.varian);
            });
        });
    })();
</script>
@endpush