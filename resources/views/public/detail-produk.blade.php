@extends('layouts.app')

@php
    $namaProduk = $produk->name ?? $produk->nama_produk ?? 'Produk Endeisme';
    $hargaNilai = (float) ($produk->price ?? $produk->harga ?? $produk->harga_jual ?? 0);
    $hargaFormat = 'Rp ' . number_format($hargaNilai, 0, ',', '.');
    $deskripsiProduk = $produk->description ?? $produk->deskripsi ?? '';
    $namaKategori = $produk->category->name
        ?? $produk->category?->nama_kategori
        ?? $produk->nama_kategori
        ?? 'Koleksi Endeisme';

    $fotoDepan = $produk->image ?? $produk->foto ?? null;
    $fotoBelakang = $produk->back_image ?? $produk->foto_belakang ?? $produk->image_back ?? null;

    $slidesFoto = [
        [
            'label' => 'Depan',
            'url'   => !empty($fotoDepan) ? asset('storage/' . ltrim((string) $fotoDepan, '/')) : null,
        ],
        [
            'label' => 'Belakang',
            'url'   => !empty($fotoBelakang) ? asset('storage/' . ltrim((string) $fotoBelakang, '/')) : null,
        ],
    ];

    $rawVarian = collect();
    if (isset($varian) && $varian instanceof \Illuminate\Support\Collection) {
        $rawVarian = $varian;
    } elseif (!empty($produk->variants)) {
        $rawVarian = collect($produk->variants);
    } elseif (!empty($produk->varian)) {
        $rawVarian = collect($produk->varian);
    }

    $varianNormalized = $rawVarian->values()->map(function ($v, $idx) {
        $desain = trim((string) ($v->desain ?? $v->design ?? ''));
        $warna  = trim((string) ($v->warna ?? $v->color ?? ''));
        $ukuran = trim((string) ($v->ukuran ?? $v->size ?? ''));
        $stok   = (int) ($v->stok_sisa ?? $v->stok ?? $v->stock ?? 0);

        $bagian = collect([$desain !== '' ? $desain : null, $warna !== '' ? $warna : null, $ukuran !== '' ? $ukuran : null])->filter();
        $label  = $bagian->isNotEmpty() ? $bagian->implode(' • ') : 'Varian #' . ($idx + 1);

        return [
            'id'     => $v->id ?? $v->id_varian ?? ($idx + 1),
            'desain' => $desain !== '' ? $desain : 'Standar',
            'warna'  => $warna !== '' ? $warna : 'Standar',
            'ukuran' => $ukuran !== '' ? $ukuran : 'All Size',
            'stok'   => max(0, $stok),
            'label'  => $label,
        ];
    });

    $opsiDesain = $varianNormalized->pluck('desain')->filter()->unique()->values();
    $opsiWarna  = $varianNormalized->pluck('warna')->filter()->unique()->values();
    $opsiUkuran = $varianNormalized->pluck('ukuran')->filter()->unique()->values();
    $totalStokSemua = $varianNormalized->sum('stok');

    $waNumber = '6285333090041';
@endphp

@section('title', $namaProduk . ' — Endeisme')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
    <div class="mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('katalog') }}"
           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#858585] hover:text-[#b42332] transition">
            ← Kembali ke Katalog
        </a>
        <span class="text-[11px] text-[#858585] hidden sm:inline">
            Beranda / Katalog / <strong class="text-[#202020]">{{ \Illuminate\Support\Str::limit($namaProduk, 32) }}</strong>
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-[#eeeeef] p-4 sm:p-6 shadow-xs grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Slider Foto Depan & Belakang (Ringkas) --}}
        <div class="md:col-span-5 max-w-[320px] w-full mx-auto">
            <div class="relative aspect-square rounded-xl bg-[#f7f7f8] overflow-hidden border border-[#eeeeef]">
                @foreach($slidesFoto as $idx => $slide)
                    <div data-slide-index="{{ $idx }}"
                         class="foto-slide w-full h-full {{ $idx === 0 ? 'block' : 'hidden' }}">
                        @if(!empty($slide['url']))
                            <img src="{{ $slide['url'] }}"
                                 alt="{{ $namaProduk }} - {{ $slide['label'] }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center text-xs text-[#858585]">
                                <span>Foto {{ $slide['label'] }} belum diunggah</span>
                            </div>
                        @endif
                    </div>
                @endforeach

                <span id="badge-sisi-foto"
                      class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#202020]/80 text-white">
                    Depan (1/2)
                </span>

                <button type="button"
                        id="btn-foto-prev"
                        aria-label="Foto sebelumnya"
                        class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#202020] border border-[#eeeeef] shadow-xs flex items-center justify-center text-sm font-bold transition cursor-pointer">
                    ‹
                </button>
                <button type="button"
                        id="btn-foto-next"
                        aria-label="Foto berikutnya"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-[#202020] border border-[#eeeeef] shadow-xs flex items-center justify-center text-sm font-bold transition cursor-pointer">
                    ›
                </button>
            </div>

            <div class="mt-2.5 grid grid-cols-2 gap-2">
                @foreach($slidesFoto as $idx => $slide)
                    <button type="button"
                            data-thumb-index="{{ $idx }}"
                            class="thumb-foto-btn flex items-center gap-2 p-1.5 rounded-xl border text-left text-[11px] font-bold transition cursor-pointer {{ $idx === 0 ? 'border-[#b42332] bg-[#fff0f1] text-[#b42332]' : 'border-[#eeeeef] bg-[#f7f7f8] text-[#292929] hover:border-stone-300' }}">
                        <span class="w-8 h-8 rounded-lg overflow-hidden bg-white border border-[#eeeeef] shrink-0 flex items-center justify-center text-[10px] text-[#858585]">
                            @if(!empty($slide['url']))
                                <img src="{{ $slide['url'] }}" alt="{{ $slide['label'] }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($slide['label'], 0, 1) }}
                            @endif
                        </span>
                        <span class="truncate">{{ $slide['label'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="mt-2.5 rounded-xl bg-[#f7f7f8] border border-[#eeeeef] px-3 py-2 flex items-center justify-between text-[11px]">
                <span class="text-[#858585]">Total Stok</span>
                <span class="font-bold text-[#202020]">{{ $totalStokSemua }} unit</span>
            </div>
        </div>

        {{-- Kolom Kanan: Info & Pemilih Varian Gaya Shopee --}}
        <div class="md:col-span-7 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div>
                    <div class="flex flex-wrap items-center gap-1.5 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#fff0f1] text-[#b42332]">
                            {{ $namaKategori }}
                        </span>
                        @if(!empty($produk->kode_produk))
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#f7f7f8] text-[#858585] border border-[#eeeeef]">
                                Kode: {{ $produk->kode_produk }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#202020] tracking-tight leading-snug">
                        {{ $namaProduk }}
                    </h1>

                    <div class="mt-3 rounded-xl bg-[#fff8f8] border border-[#f5ced2] px-4 py-2.5 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#858585] block">Harga Satuan</span>
                            <span class="text-xl sm:text-2xl font-extrabold text-[#b42332]">{{ $hargaFormat }}</span>
                        </div>
                        <div id="info-stok-aktif" class="text-xs font-bold px-2.5 py-1 rounded-full bg-white border border-[#eeeeef] text-[#202020]">
                            Stok: {{ $totalStokSemua }}
                        </div>
                    </div>
                </div>

                @if(!empty($deskripsiProduk))
                    <div class="pt-3 border-t border-[#f0f0f0]">
                        <h2 class="text-[11px] font-bold uppercase tracking-wider text-[#858585] mb-1">
                            Deskripsi Produk
                        </h2>
                        <p class="text-xs sm:text-sm text-[#292929] leading-relaxed whitespace-pre-line">
                            {{ $deskripsiProduk }}
                        </p>
                    </div>
                @endif

                @if($varianNormalized->isNotEmpty())
                    <div class="pt-3 border-t border-[#f0f0f0] space-y-4">
                        @if($opsiDesain->count() > 1)
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-[#858585]">
                                        Desain
                                    </label>
                                    <span id="label-desain-terpilih" class="text-xs font-bold text-[#202020]"></span>
                                </div>
                                <div id="grup-desain" class="flex flex-wrap gap-1.5">
                                    @foreach($opsiDesain as $des)
                                        <button type="button"
                                                data-attr="desain"
                                                data-val="{{ $des }}"
                                                class="attr-btn px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer border-stone-200 bg-white text-[#202020] hover:border-[#b42332]">
                                            {{ $des }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($opsiWarna->isNotEmpty())
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-[#858585]">
                                        Warna
                                    </label>
                                    <span id="label-warna-terpilih" class="text-xs font-bold text-[#202020]"></span>
                                </div>
                                <div id="grup-warna" class="flex flex-wrap gap-1.5">
                                    @foreach($opsiWarna as $wrn)
                                        <button type="button"
                                                data-attr="warna"
                                                data-val="{{ $wrn }}"
                                                class="attr-btn px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer border-stone-200 bg-white text-[#202020] hover:border-[#b42332]">
                                            {{ $wrn }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($opsiUkuran->isNotEmpty())
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-[#858585]">
                                        Ukuran
                                    </label>
                                    <span id="label-ukuran-terpilih" class="text-xs font-bold text-[#202020]"></span>
                                </div>
                                <div id="grup-ukuran" class="flex flex-wrap gap-1.5">
                                    @foreach($opsiUkuran as $ukr)
                                        <button type="button"
                                                data-attr="ukuran"
                                                data-val="{{ $ukr }}"
                                                class="attr-btn min-w-[3rem] text-center px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer border-stone-200 bg-white text-[#202020] hover:border-[#b42332]">
                                            {{ $ukr }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <div>
                                <label class="text-[11px] font-bold uppercase tracking-wider text-[#858585] block">
                                    Jumlah
                                </label>
                                <span id="catatan-kombinasi" class="text-[11px] text-[#858585]"></span>
                            </div>

                            <div class="inline-flex items-center rounded-xl border border-stone-300 bg-white overflow-hidden">
                                <button type="button"
                                        id="btn-qty-minus"
                                        class="w-9 h-9 flex items-center justify-center text-sm font-bold text-[#202020] hover:bg-[#f7f7f8] transition cursor-pointer">
                                    −
                                </button>
                                <input type="number"
                                       id="input-qty"
                                       value="1"
                                       min="1"
                                       aria-label="Jumlah pesanan"
                                       class="w-12 h-9 text-center text-xs sm:text-sm font-extrabold text-[#202020] border-x border-stone-200 focus:outline-none">
                                <button type="button"
                                        id="btn-qty-plus"
                                        class="w-9 h-9 flex items-center justify-center text-sm font-bold text-[#202020] hover:bg-[#f7f7f8] transition cursor-pointer">
                                    +
                                </button>
                            </div>
                        </div>

                        <div class="rounded-xl bg-[#f7f7f8] border border-[#eeeeef] px-4 py-3 flex items-center justify-between">
                            <span class="text-xs font-bold text-[#858585]">Estimasi Subtotal</span>
                            <span id="subtotal-display" class="text-base sm:text-lg font-extrabold text-[#202020]">{{ $hargaFormat }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-[#f0f0f0]">
                <a id="btn-wa-order"
                   href="https://wa.me/{{ $waNumber }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-[#b42332] hover:bg-[#941b28] text-white text-xs sm:text-sm font-extrabold shadow-md shadow-[#b42332]/20 transition">
                    <span>Pesan via WhatsApp (0853-3309-0041)</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const slides = document.querySelectorAll('.foto-slide');
        const thumbs = document.querySelectorAll('.thumb-foto-btn');
        const btnPrev = document.getElementById('btn-foto-prev');
        const btnNext = document.getElementById('btn-foto-next');
        const badgeSisi = document.getElementById('badge-sisi-foto');
        const slideLabels = ['Depan', 'Belakang'];
        let activeSlide = 0;

        function showSlide(index) {
            if (!slides.length) return;
            const total = slides.length;
            activeSlide = ((index % total) + total) % total;

            slides.forEach((el, i) => {
                el.classList.toggle('hidden', i !== activeSlide);
                el.classList.toggle('block', i === activeSlide);
            });

            thumbs.forEach((btn, i) => {
                const isActive = i === activeSlide;
                btn.classList.toggle('border-[#b42332]', isActive);
                btn.classList.toggle('bg-[#fff0f1]', isActive);
                btn.classList.toggle('text-[#b42332]', isActive);
                btn.classList.toggle('border-[#eeeeef]', !isActive);
                btn.classList.toggle('bg-[#f7f7f8]', !isActive);
                btn.classList.toggle('text-[#292929]', !isActive);
            });

            if (badgeSisi) {
                badgeSisi.textContent = `${slideLabels[activeSlide] || 'Foto'} (${activeSlide + 1}/${total})`;
            }
        }

        if (btnPrev) btnPrev.addEventListener('click', () => showSlide(activeSlide - 1));
        if (btnNext) btnNext.addEventListener('click', () => showSlide(activeSlide + 1));
        thumbs.forEach(btn => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.thumbIndex, 10);
                if (!isNaN(idx)) showSlide(idx);
            });
        });

        const variants = @json($varianNormalized);
        const unitPrice = {{ (int) round($hargaNilai) }};
        const namaProduk = @json($namaProduk);
        const waNumber = '{{ $waNumber }}';
        const hasMultipleDesign = {{ $opsiDesain->count() > 1 ? 'true' : 'false' }};

        const waBtn = document.getElementById('btn-wa-order');
        const qtyInput = document.getElementById('input-qty');
        const btnMinus = document.getElementById('btn-qty-minus');
        const btnPlus = document.getElementById('btn-qty-plus');
        const stokBadge = document.getElementById('info-stok-aktif');
        const subtotalEl = document.getElementById('subtotal-display');
        const catatanEl = document.getElementById('catatan-kombinasi');

        const labelDesain = document.getElementById('label-desain-terpilih');
        const labelWarna = document.getElementById('label-warna-terpilih');
        const labelUkuran = document.getElementById('label-ukuran-terpilih');

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        if (!Array.isArray(variants) || variants.length === 0) {
            if (waBtn) {
                const msg = `Halo Endeisme, saya ingin memesan:\n• Produk: ${namaProduk}\n• Jumlah: 1\n• Total: ${formatRupiah(unitPrice)}`;
                waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
            }
            return;
        }

        const initialVariant = variants.find(v => v.stok > 0) || variants[0];

        let selected = {
            desain: initialVariant.desain,
            warna: initialVariant.warna,
            ukuran: initialVariant.ukuran,
            qty: initialVariant.stok > 0 ? 1 : 0,
        };

        function findMatchingVariant() {
            return (
                variants.find(v =>
                    (!hasMultipleDesign || v.desain === selected.desain) &&
                    v.warna === selected.warna &&
                    v.ukuran === selected.ukuran
                ) ||
                variants.find(v => v.warna === selected.warna && v.ukuran === selected.ukuran) ||
                variants.find(v => v.warna === selected.warna) ||
                variants[0]
            );
        }

        function refreshAvailability() {
            const buttons = document.querySelectorAll('.attr-btn');
            buttons.forEach(btn => {
                const attr = btn.dataset.attr;
                const val = btn.dataset.val;

                const matchingList = variants.filter(v => {
                    if (attr === 'desain') {
                        return v.desain === val && v.warna === selected.warna && v.ukuran === selected.ukuran;
                    }
                    if (attr === 'warna') {
                        return (!hasMultipleDesign || v.desain === selected.desain) && v.warna === val && v.ukuran === selected.ukuran;
                    }
                    if (attr === 'ukuran') {
                        return (!hasMultipleDesign || v.desain === selected.desain) && v.warna === selected.warna && v.ukuran === val;
                    }
                    return false;
                });

                const stokKombinasi = matchingList.reduce((acc, item) => acc + Number(item.stok || 0), 0);
                const isSelected = selected[attr] === val;
                const isEmpty = stokKombinasi <= 0;

                btn.classList.remove(
                    'border-[#b42332]', 'bg-[#fff0f1]', 'text-[#b42332]', 'font-bold',
                    'border-stone-200', 'bg-white', 'text-[#202020]', 'font-semibold',
                    'opacity-45', 'line-through'
                );

                if (isSelected) {
                    btn.classList.add('border-[#b42332]', 'bg-[#fff0f1]', 'text-[#b42332]', 'font-bold');
                } else {
                    btn.classList.add('border-stone-200', 'bg-white', 'text-[#202020]', 'font-semibold');
                }

                if (isEmpty && !isSelected) {
                    btn.classList.add('opacity-45', 'line-through');
                }
            });
        }

        function syncUi() {
            const matched = findMatchingVariant();
            const maxStok = matched ? Number(matched.stok || 0) : 0;

            if (maxStok <= 0) {
                selected.qty = 0;
            } else if (selected.qty < 1) {
                selected.qty = 1;
            } else if (selected.qty > maxStok) {
                selected.qty = maxStok;
            }

            if (labelDesain) labelDesain.textContent = selected.desain;
            if (labelWarna) labelWarna.textContent = selected.warna;
            if (labelUkuran) labelUkuran.textContent = selected.ukuran;

            if (stokBadge) {
                stokBadge.textContent = maxStok > 0 ? `Stok: ${maxStok}` : 'Stok Habis';
                stokBadge.className = maxStok > 0
                    ? 'text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700'
                    : 'text-xs font-bold px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700';
            }

            if (catatanEl) {
                const detailPilihan = hasMultipleDesign
                    ? `${selected.desain} • ${selected.warna} • ${selected.ukuran}`
                    : `${selected.warna} • ${selected.ukuran}`;
                catatanEl.textContent = maxStok > 0
                    ? `Pilihan: ${detailPilihan}`
                    : `Kombinasi ${detailPilihan} sedang kosong`;
            }

            if (qtyInput) {
                qtyInput.max = Math.max(0, maxStok);
                qtyInput.value = selected.qty;
                qtyInput.disabled = maxStok <= 0;
            }
            if (btnMinus) btnMinus.disabled = selected.qty <= 1;
            if (btnPlus) btnPlus.disabled = selected.qty >= maxStok;

            const subtotal = unitPrice * Math.max(selected.qty, maxStok > 0 ? 1 : 0);
            if (subtotalEl) {
                subtotalEl.textContent = formatRupiah(subtotal);
            }

            refreshAvailability();

            if (waBtn) {
                const jumlahKirim = maxStok > 0 ? selected.qty : 1;
                const totalKirim = unitPrice * jumlahKirim;
                const barisVarian = hasMultipleDesign
                    ? `• Varian: ${selected.desain} / Warna ${selected.warna} / Ukuran ${selected.ukuran}`
                    : `• Varian: Warna ${selected.warna} / Ukuran ${selected.ukuran}`;

                const pesan = [
                    'Halo Endeisme, saya ingin memesan:',
                    `• Produk: ${namaProduk}`,
                    barisVarian,
                    `• Jumlah: ${jumlahKirim}`,
                    `• Total: ${formatRupiah(totalKirim)}`
                ].join('\n');

                waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(pesan)}`;
            }
        }

        document.querySelectorAll('.attr-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const attr = this.dataset.attr;
                const val = this.dataset.val;
                selected[attr] = val;

                const exactMatch = variants.find(v =>
                    (!hasMultipleDesign || v.desain === selected.desain) &&
                    v.warna === selected.warna &&
                    v.ukuran === selected.ukuran &&
                    v.stok > 0
                );

                if (!exactMatch) {
                    const fallbackWithStock =
                        variants.find(v => v[attr] === val && v.stok > 0) ||
                        variants.find(v => v.stok > 0);

                    if (fallbackWithStock) {
                        selected.desain = fallbackWithStock.desain;
                        selected.warna = fallbackWithStock.warna;
                        selected.ukuran = fallbackWithStock.ukuran;
                    }
                }

                syncUi();
            });
        });

        if (btnMinus) {
            btnMinus.addEventListener('click', function () {
                if (selected.qty > 1) {
                    selected.qty -= 1;
                    syncUi();
                }
            });
        }

        if (btnPlus) {
            btnPlus.addEventListener('click', function () {
                const matched = findMatchingVariant();
                const maxStok = matched ? Number(matched.stok || 0) : 0;
                if (selected.qty < maxStok) {
                    selected.qty += 1;
                    syncUi();
                }
            });
        }

        if (qtyInput) {
            qtyInput.addEventListener('change', function () {
                const matched = findMatchingVariant();
                const maxStok = matched ? Number(matched.stok || 0) : 0;
                const parsed = parseInt(this.value, 10);
                if (isNaN(parsed) || parsed < 1) {
                    selected.qty = maxStok > 0 ? 1 : 0;
                } else {
                    selected.qty = Math.min(parsed, maxStok);
                }
                syncUi();
            });
        }

        syncUi();
    })();
</script>
@endsection