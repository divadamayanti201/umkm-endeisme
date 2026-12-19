@extends('layouts.app')

@section('title', 'Beranda — Endeisme')

@section('content')
    {{-- Hero Editorial --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8">
        <div class="rounded-3xl ikat-grid text-white overflow-hidden border border-[#2d2d2d] shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center p-7 sm:p-10 lg:p-12">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15">
                        <span class="w-2 h-2 rounded-full bg-[#ff6b7a]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-rose-100">
                            Identitas Lokal • Tanah Ende, Flores
                        </span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.06]">
                        Jejak <span class="text-[#ff6b7a]">Budaya Ende</span> dalam Setiap Karya.
                    </h1>

                    <p class="text-sm sm:text-base text-stone-300 leading-relaxed max-w-xl">
                        <strong>Endeisme</strong> merangkum semangat berkarya anak muda Ende dengan penghormatan pada nilai adat, filosofi motif tenun, serta pesona alam Kelimutu dalam karya yang rapi dan relevan dipakai sehari-hari.
                    </p>

                    <div class="pt-1 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('katalog') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#b42332] hover:bg-[#941b28] text-white text-xs sm:text-sm font-extrabold shadow-md shadow-[#b42332]/25 transition">
                            <span>Jelajahi Katalog</span>
                            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        </a>
                        <a href="#budaya-ende"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white/10 hover:bg-white/15 text-white text-xs sm:text-sm font-bold border border-white/15 transition">
                            <span>Filosofi Budaya Ende</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-white text-[#202020] p-6 sm:p-7 shadow-xl">
                        <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#eeeeef]">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#b42332]">
                                    Kearifan Endeisme
                                </span>
                                <h2 class="text-base font-extrabold text-[#202020] mt-0.5">
                                    Sari Nilai Budaya Ende
                                </h2>
                            </div>
                            <span class="w-9 h-9 rounded-xl bg-[#fff0f1] text-[#b42332] flex items-center justify-center">
                                <i data-lucide="compass" class="w-5 h-5"></i>
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 my-4" id="pillarTabs">
                            <button type="button" data-pillar="tenun"
                                    class="pillar-btn text-left px-3 py-2 rounded-xl text-xs font-bold bg-[#b42332] text-white transition cursor-pointer">
                                Motif &amp; Tenun
                            </button>
                            <button type="button" data-pillar="kelimutu"
                                    class="pillar-btn text-left px-3 py-2 rounded-xl text-xs font-bold bg-[#f7f7f8] text-[#292929] hover:bg-[#fff0f1] transition cursor-pointer">
                                Jiwa Kelimutu
                            </button>
                            <button type="button" data-pillar="adat"
                                    class="pillar-btn text-left px-3 py-2 rounded-xl text-xs font-bold bg-[#f7f7f8] text-[#292929] hover:bg-[#fff0f1] transition cursor-pointer">
                                Persaudaraan Ende
                            </button>
                            <button type="button" data-pillar="karya"
                                    class="pillar-btn text-left px-3 py-2 rounded-xl text-xs font-bold bg-[#f7f7f8] text-[#292929] hover:bg-[#fff0f1] transition cursor-pointer">
                                Karya Generasi Muda
                            </button>
                        </div>

                        <div id="pillarDetail" class="rounded-2xl bg-[#f7f7f8] border border-[#eeeeef] p-4">
                            <div id="pillarTitle" class="text-sm font-extrabold text-[#202020]">
                                Makna Motif &amp; Tenun Ikat
                            </div>
                            <p id="pillarDesc" class="mt-1.5 text-xs text-[#292929] leading-relaxed">
                                Setiap garis dan pola geometris merepresentasikan keseimbangan hidup, ketelitian, serta penghormatan terhadap warisan budaya yang dijaga lintas generasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Produk --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="bg-white rounded-2xl border border-[#eeeeef] p-6 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3.5">
                    <span class="w-1.5 h-9 rounded-full bg-[#b42332]"></span>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#202020]">Kategori Produk</h2>
                        <p class="text-xs text-[#858585]">Pilih kategori koleksi sesuai gaya dan kebutuhanmu.</p>
                    </div>
                </div>
                <a href="{{ route('katalog') }}"
                   class="inline-flex items-center gap-1.5 self-start sm:self-auto px-4 py-2 rounded-full bg-[#f7f7f8] hover:bg-[#fff0f1] border border-[#eeeeef] text-xs font-bold text-[#202020] hover:text-[#b42332] transition">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            @php
                $daftarKategori = (isset($kategori) && $kategori->isNotEmpty())
                    ? $kategori->take(5)
                    : collect([
                        (object)['id' => null, 'name' => 'Kaos', 'ikon' => 'shirt'],
                        (object)['id' => null, 'name' => 'Totebag', 'ikon' => 'shopping-bag'],
                        (object)['id' => null, 'name' => 'Topi', 'ikon' => 'compass'],
                        (object)['id' => null, 'name' => 'Outer & Kemeja', 'ikon' => 'layers'],
                        (object)['id' => null, 'name' => 'Aksesori', 'ikon' => 'sparkles'],
                    ]);
                $ikonKategori = ['shirt', 'shopping-bag', 'compass', 'layers', 'sparkles'];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                @foreach($daftarKategori as $idx => $kat)
                    @php
                        $idKat = $kat->id ?? $kat->id_kategori ?? null;
                        $namaKat = $kat->name ?? $kat->nama_kategori ?? 'Kategori';
                        $urlKat = route('katalog', !empty($idKat) ? ['kategori' => $idKat] : []);
                        $namaIkon = $kat->ikon ?? ($ikonKategori[$idx % count($ikonKategori)]);
                    @endphp
                    <a href="{{ $urlKat }}"
                       class="group flex flex-col items-center text-center p-4 rounded-2xl bg-[#f7f7f8] hover:bg-[#fff0f1] border border-transparent hover:border-[#e5a5aa] transition">
                        <div class="w-16 h-16 rounded-2xl bg-white border border-[#eeeeef] group-hover:border-[#b42332] flex items-center justify-center text-[#202020] group-hover:text-[#b42332] transition">
                            <i data-lucide="{{ $namaIkon }}" class="w-7 h-7"></i>
                        </div>
                        <span class="mt-3 text-xs sm:text-sm font-bold text-[#202020] group-hover:text-[#b42332] transition">
                            {{ $namaKat }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Produk Unggulan (Memakai Komponen <x-product-card />) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#b42332]">Koleksi Terpilih</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#202020] mt-0.5">Produk Unggulan</h2>
            </div>
            <a href="{{ route('katalog') }}" class="text-xs font-bold text-[#b42332] hover:underline">
                Buka Katalog Lengkap →
            </a>
        </div>

        @php
            $koleksiTampil = (isset($produkUnggulan) && $produkUnggulan->isNotEmpty())
                ? $produkUnggulan
                : (isset($produk) ? $produk->take(5) : collect());
        @endphp

        @if($koleksiTampil->isEmpty())
            <div class="rounded-2xl border border-[#eeeeef] bg-white p-10 text-center text-sm text-[#858585]">
                Belum ada produk unggulan yang ditampilkan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">
                @foreach($koleksiTampil as $item)
                    <x-product-card :produk="$item" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Nilai Budaya Ende --}}
    <section id="budaya-ende" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="rounded-3xl bg-white border border-[#eeeeef] overflow-hidden">
            <div class="h-2.5 w-full tenun-border"></div>
            <div class="p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-[#202020] text-white p-5">
                        <h3 class="font-extrabold text-sm">Akar &amp; Kearifan Ende</h3>
                        <p class="mt-1.5 text-xs text-stone-300 leading-relaxed">
                            Menghormati nilai luhur dan rasa kekeluargaan yang menjadi napas budaya masyarakat Ende.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-[#f7f7f8] border border-[#eeeeef] p-5">
                        <h3 class="font-extrabold text-sm text-[#202020]">Harmoni Alam Kelimutu</h3>
                        <p class="mt-1.5 text-xs text-[#858585] leading-relaxed">
                            Terinspirasi dari kekayaan nuansa alam dan keteguhan lanskap Flores bagian tengah.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-[#f7f7f8] border border-[#eeeeef] p-5">
                        <h3 class="font-extrabold text-sm text-[#202020]">Filosofi Motif Tenun</h3>
                        <p class="mt-1.5 text-xs text-[#858585] leading-relaxed">
                            Mengangkat simbolisme pola dan warna tenun ke dalam bahasa visual yang bersih.
                        </p>
                    </div>
                    <div class="rounded-2xl bg-[#fff0f1] border border-[#f5ced2] p-5">
                        <h3 class="font-extrabold text-sm text-[#202020]">Semangat Generasi Muda</h3>
                        <p class="mt-1.5 text-xs text-[#292929] leading-relaxed">
                            Mendorong anak muda Ende tampil percaya diri membawa identitas budaya ke ruang kreatif.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#fff0f1] text-[#b42332] text-xs font-extrabold">
                        Tentang Endeisme
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-[#202020] leading-tight">
                        Lebih dari Sekadar Pakaian
                    </h2>
                    <p class="text-sm text-[#292929] leading-relaxed">
                        <strong>Endeisme</strong> lahir dari kecintaan pada tanah Ende—daerah yang kaya akan cerita sejarah, filosofi motif tenun, keagungan alam, dan kehangatan persaudaraan. Setiap karya dirancang agar tetap berakar pada nilai Ende namun tampil rapi dan nyaman dipakai sehari-hari.
                    </p>
                    <div class="pt-2 flex items-center gap-4">
                        <a href="{{ route('katalog') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition">
                            <span>Lihat Katalog</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <span class="text-xs sm:text-sm font-extrabold italic text-[#b42332]">“Ende Untuk Kita”</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section id="testimoni" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center max-w-lg mx-auto mb-7">
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#b42332]">Suara Pelanggan</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#202020] mt-1">Apa Kata Mereka?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl border border-[#eeeeef] p-6">
                <p class="text-xs sm:text-sm text-[#292929] leading-relaxed">
                    “Desainnya kuat secara karakter, nyaman dipakai harian, dan punya rasa kebanggaan budaya Ende yang pas.”
                </p>
                <div class="mt-4 pt-3 border-t border-[#f2f2f3] text-xs font-bold text-[#202020]">
                    Maria K. <span class="font-normal text-[#858585]">• Ende, NTT</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-[#eeeeef] p-6">
                <p class="text-xs sm:text-sm text-[#292929] leading-relaxed">
                    “Konsepnya modern dan bersih, tapi tetap membawa nilai daerah. Pilihan ukuran dan variannya jelas.”
                </p>
                <div class="mt-4 pt-3 border-t border-[#f2f2f3] text-xs font-bold text-[#202020]">
                    Andre R. <span class="font-normal text-[#858585]">• Maumere</span>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-[#eeeeef] p-6">
                <p class="text-xs sm:text-sm text-[#292929] leading-relaxed">
                    “Pemesanan lewat WhatsApp praktis dan cepat direspons. Bangga lihat brand lokal Ende tampil rapi.”
                </p>
                <div class="mt-4 pt-3 border-t border-[#f2f2f3] text-xs font-bold text-[#202020]">
                    Rian S. <span class="font-normal text-[#858585]">• Kupang</span>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const pillarData = {
            tenun: {
                title: 'Makna Motif & Tenun Ikat',
                desc: 'Setiap garis dan pola geometris merepresentasikan keseimbangan hidup, ketelitian, serta penghormatan terhadap warisan budaya yang dijaga lintas generasi.'
            },
            kelimutu: {
                title: 'Inspirasi Alam & Jiwa Kelimutu',
                desc: 'Menggambarkan keteguhan tanah Flores dan kekayaan warna alam yang menjadi kebanggaan sekaligus pengingat untuk merawat lingkungan.'
            },
            adat: {
                title: 'Persaudaraan & Kearifan Ende',
                desc: 'Menjunjung tinggi rasa saling menghargai, kebersamaan, dan kehangatan relasi sosial dalam kehidupan sehari-hari.'
            },
            karya: {
                title: 'Ruang Ekspresi Generasi Muda',
                desc: 'Mendorong anak muda Ende tampil percaya diri membawa identitas budaya ke ruang kreatif dan gaya hidup masa kini.'
            }
        };

        const pillarBtns = document.querySelectorAll('.pillar-btn');
        const pillarTitle = document.getElementById('pillarTitle');
        const pillarDesc = document.getElementById('pillarDesc');

        pillarBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const info = pillarData[this.dataset.pillar];
                if (!info) return;

                pillarBtns.forEach(b => {
                    b.classList.remove('bg-[#b42332]', 'text-white');
                    b.classList.add('bg-[#f7f7f8]', 'text-[#292929]');
                });

                this.classList.remove('bg-[#f7f7f8]', 'text-[#292929]');
                this.classList.add('bg-[#b42332]', 'text-white');

                pillarTitle.textContent = info.title;
                pillarDesc.textContent = info.desc;
            });
        });
    })();
</script>
@endpush