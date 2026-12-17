<footer class="bg-stone-900 text-stone-300 mt-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
        <div>
            <h3 class="text-white font-bold text-lg mb-2">ENDEISME</h3>
            <p class="text-stone-400 leading-relaxed">
                UMKM lokal asal Ende, Nusa Tenggara Timur yang menghadirkan karya sandang dan produk kreatif bernuansa budaya lokal.
            </p>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-2">Navigasi</h4>
            <ul class="space-y-1.5 text-stone-400">
                <li><a href="{{ route('beranda') }}" class="hover:text-white">Beranda</a></li>
                <li><a href="{{ route('beranda') }}#tentang" class="hover:text-white">Profil UMKM</a></li>
                <li><a href="{{ route('katalog') }}" class="hover:text-white">Katalog Produk</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-2">Kontak & Lokasi</h4>
            <p class="text-stone-400">Ende, Flores, Nusa Tenggara Timur</p>
            <p class="text-stone-400 mt-1">Pemesanan langsung tersedia melalui katalog & WhatsApp.</p>
        </div>
    </div>
    <div class="border-t border-stone-800 py-4 text-center text-xs text-stone-500">
        &copy; {{ date('Y') }} Endeisme. Sistem Informasi Pengelolaan Produk & Pemesanan.
    </div>
</footer>