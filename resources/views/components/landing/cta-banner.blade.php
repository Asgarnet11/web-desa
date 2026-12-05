<section id="documentation-highlight-banner" class="relative bg-[#0B1120] text-white overflow-hidden">
    {{-- Full-Bleed Atmospheric Documentation Photograph --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1800&q=80"
             alt="Dokumentasi Partisipasi & Aspirasi Warga Kelurahan Konda"
             loading="lazy"
             class="w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-b from-[#111827] via-[#0F172A]/75 to-[#0B1120]/95"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 sm:py-28 flex flex-col items-center text-center space-y-8">
        {{-- Minimal Uppercase Horizontal Sub-Nav Strip (Fidelity to Reference) --}}
        <nav aria-label="Navigasi Dokumentasi & Layanan"
             class="flex flex-wrap items-center justify-center gap-x-6 sm:gap-x-10 gap-y-2 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-slate-200/90">
            <a href="#profil" class="hover:text-white transition-colors py-1">Profil</a>
            <a href="#galeri" class="hover:text-white transition-colors py-1">Galeri</a>
            <a href="{{ route('layanan.index') }}" class="hover:text-white transition-colors py-1">Layanan</a>
            <a href="{{ route('pengaduan.index') }}"
               class="text-white py-1 border-b-2 border-[#B91C1C]">
                Aspirasi
            </a>
            <a href="{{ route('dokumen.index') }}" class="hover:text-white transition-colors py-1">Arsip KIP</a>
            <a href="{{ route('peta.index') }}" class="hover:text-white transition-colors py-1">Peta GIS</a>
        </nav>

        {{-- Signature High-Contrast Crimson Documentation Banner --}}
        <div class="inline-block bg-[#B91C1C] px-6 sm:px-12 py-3.5 sm:py-4 rounded-sm shadow-2xl">
            <h2 class="font-display font-extrabold text-lg sm:text-2xl lg:text-[28px] uppercase tracking-[0.14em] text-white leading-tight">
                Pusat Aspirasi &amp; Dokumentasi Kelurahan Konda
            </h2>
        </div>

        <p class="text-xs sm:text-sm font-medium uppercase tracking-[0.22em] text-slate-300">
            Lapor Warga &bull; Dokumen Publik KIP &bull; Konawe Selatan {{ date('Y') }}
        </p>

        {{-- Crisp Minimalist Action Row --}}
        <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
            <a href="{{ route('pengaduan.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-slate-900 font-bold text-xs sm:text-sm hover:bg-[#FFB703] transition-colors shadow-lg">
                <span>Ajukan Aspirasi &amp; Aduan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
            <a href="{{ route('dokumen.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 font-semibold text-xs sm:text-sm backdrop-blur-xs transition-colors">
                <span>Unduh Dokumen Publik</span>
            </a>
        </div>
    </div>
</section>
