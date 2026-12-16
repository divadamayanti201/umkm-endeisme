<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Endeisme — Budaya & Karya Ende')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,600..800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        if (window.tailwind) {
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"DM Sans"', 'sans-serif'],
                        },
                        colors: {
                            ende: {
                                red: '#b42332',
                                redDark: '#941b28',
                                redLight: '#fff0f1',
                                black: '#202020',
                                text: '#292929',
                                muted: '#858585',
                                bg: '#f7f7f8',
                                border: '#eeeeef',
                            }
                        }
                    }
                }
            };
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --red: #b42332;
            --red-dark: #941b28;
            --red-light: #fff0f1;
            --black: #202020;
            --text: #292929;
            --muted: #858585;
            --bg: #f7f7f8;
            --white: #ffffff;
            --border: #eeeeef;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
        }

        .ikat-grid {
            background-color: #202020;
            background-image:
                linear-gradient(30deg, rgba(180, 35, 50, 0.24) 12%, transparent 12.5%, transparent 87%, rgba(180, 35, 50, 0.24) 87.5%, rgba(180, 35, 50, 0.24)),
                linear-gradient(150deg, rgba(180, 35, 50, 0.24) 12%, transparent 12.5%, transparent 87%, rgba(180, 35, 50, 0.24) 87.5%, rgba(180, 35, 50, 0.24)),
                linear-gradient(30deg, rgba(180, 35, 50, 0.24) 12%, transparent 12.5%, transparent 87%, rgba(180, 35, 50, 0.24) 87.5%, rgba(180, 35, 50, 0.24)),
                linear-gradient(150deg, rgba(180, 35, 50, 0.24) 12%, transparent 12.5%, transparent 87%, rgba(180, 35, 50, 0.24) 87.5%, rgba(180, 35, 50, 0.24)),
                linear-gradient(60deg, rgba(255, 255, 255, 0.045) 25%, transparent 25.5%, transparent 75%, rgba(255, 255, 255, 0.045) 75%, rgba(255, 255, 255, 0.045)),
                linear-gradient(60deg, rgba(255, 255, 255, 0.045) 25%, transparent 25.5%, transparent 75%, rgba(255, 255, 255, 0.045) 75%, rgba(255, 255, 255, 0.045));
            background-size: 64px 112px;
            background-position: 0 0, 0 0, 32px 56px, 32px 56px, 0 0, 32px 56px;
        }

        .tenun-border {
            background-image: repeating-linear-gradient(
                -45deg,
                #b42332,
                #b42332 8px,
                #202020 8px,
                #202020 16px,
                #fff0f1 16px,
                #fff0f1 20px
            );
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased selection:bg-[#b42332] selection:text-white flex flex-col min-h-screen">

    {{-- Top Bar --}}
    <div class="bg-[#b42332] text-white text-[11px] sm:text-xs py-2 px-4 border-b border-[#941b28]">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <span class="font-medium truncate">
                Endeisme • Merawat Nilai Budaya Tanah Ende melalui Karya Lokal Berkualitas
            </span>
            <a href="https://wa.me/6285333090041?text={{ rawurlencode('Halo Endeisme, saya ingin bertanya tentang produk Endeisme.') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="hidden sm:inline-flex items-center gap-1 font-bold text-rose-100 hover:text-white transition shrink-0">
                <span>WA: 0853-3309-0041</span>
                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-[#eeeeef]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 shrink-0 group">
                <span class="w-10 h-10 rounded-xl bg-[#b42332] group-hover:bg-[#941b28] text-white font-extrabold flex items-center justify-center text-base shadow-sm transition">
                    E
                </span>
                <div class="leading-none">
                    <div class="font-extrabold text-base tracking-wider text-[#202020]">ENDEISME</div>
                    <div class="text-[10px] uppercase tracking-[0.18em] text-[#858585] font-bold mt-1">
                        Budaya &amp; Karya Ende
                    </div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-xs font-bold text-[#292929]">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-[#b42332]' : 'hover:text-[#b42332]' }} transition">
                    Beranda
                </a>
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog*') ? 'text-[#b42332]' : 'hover:text-[#b42332]' }} transition">
                    Katalog
                </a>
                <a href="{{ route('beranda') }}#budaya-ende" class="hover:text-[#b42332] transition">
                    Budaya Ende
                </a>
                <a href="{{ route('beranda') }}#testimoni" class="hover:text-[#b42332] transition">
                    Testimoni
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <form action="{{ route('katalog') }}" method="GET" class="hidden sm:block relative">
                    <input type="text"
                           name="cari"
                           value="{{ request('cari') }}"
                           placeholder="Cari koleksi..."
                           class="w-44 lg:w-56 rounded-full bg-[#f7f7f8] border border-[#eeeeef] pl-4 pr-9 py-2 text-xs text-[#202020] placeholder-[#858585] focus:outline-none focus:bg-white focus:border-[#b42332] transition">
                    <button type="submit" aria-label="Cari produk" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#858585] hover:text-[#b42332]">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </button>
                </form>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition">
                            <span>Dashboard</span>
                        </a>
                    @elseif(auth()->user()->role === 'kasir')
                        <a href="{{ route('kasir.dashboard') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition">
                            <span>Kasir</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#202020] hover:bg-[#b42332] text-white text-xs font-bold transition">
                        <span>Masuk</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Footer --}}
    <footer class="bg-[#202020] text-stone-300 pt-14 pb-7 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-white/10">
                <div class="space-y-3">
                    <div class="flex items-center gap-2.5 text-white font-extrabold text-base tracking-wider">
                        <span class="w-9 h-9 rounded-xl bg-[#b42332] flex items-center justify-center text-sm">E</span>
                        <span>ENDEISME</span>
                    </div>
                    <p class="text-xs text-stone-400 leading-relaxed">
                        Brand lokal asal Ende yang merangkum nilai budaya, semangat berkarya, dan gaya modern dalam satu identitas.
                    </p>
                </div>

                <div>
                    <h4 class="text-white text-xs font-extrabold uppercase tracking-wider mb-3.5">Menu Cepat</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('beranda') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('katalog') }}" class="hover:text-white transition">Katalog Produk</a></li>
                        <li><a href="{{ route('beranda') }}#budaya-ende" class="hover:text-white transition">Budaya Ende</a></li>
                        <li><a href="{{ route('beranda') }}#testimoni" class="hover:text-white transition">Testimoni</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white text-xs font-extrabold uppercase tracking-wider mb-3.5">Akses &amp; Informasi</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('katalog') }}" class="hover:text-white transition">Semua Kategori</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login Tim (Admin / Kasir)</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white text-xs font-extrabold uppercase tracking-wider mb-3.5">Kontak &amp; Pemesanan</h4>
                    <ul class="space-y-3 text-xs text-stone-400">
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#b42332] shrink-0"></i>
                            <span>Ende, Nusa Tenggara Timur</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-[#b42332] shrink-0"></i>
                            <a href="https://wa.me/6285333090041" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">
                                0853-3309-0041 (WhatsApp)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-stone-500">
                <span>© {{ date('Y') }} Endeisme. All rights reserved.</span>
                <span>Bangga Pakai Karya Lokal Ende</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>