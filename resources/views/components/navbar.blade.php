<nav class="bg-white border-b border-stone-200 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('beranda') }}" class="text-xl font-bold tracking-tight text-amber-800">
                ENDEISME
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-stone-700">
                <a href="{{ route('beranda') }}" class="hover:text-amber-700 {{ request()->routeIs('beranda') ? 'text-amber-800 font-semibold' : '' }}">
                    Beranda & Profil
                </a>
                <a href="{{ route('beranda') }}#tentang" class="hover:text-amber-700">
                    Tentang UMKM
                </a>
                <a href="{{ route('katalog') }}" class="hover:text-amber-700 {{ request()->routeIs('katalog*') ? 'text-amber-800 font-semibold' : '' }}">
                    Katalog Produk
                </a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-800 text-white hover:bg-amber-900">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('kasir.dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-800 text-white hover:bg-amber-900">
                            Dashboard Kasir
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium rounded-lg border border-amber-800 text-amber-800 hover:bg-amber-50">
                        Login Staf
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>