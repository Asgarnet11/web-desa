<section id="documentation-highlight-banner" class="relative bg-[#0B1120] text-white overflow-hidden">
    <div class="absolute inset-0">
        <img src="/images/editorial/gotong-royong-santri.jpg"
             alt="Dokumentasi gotong royong dan partisipasi masyarakat"
             loading="lazy"
             decoding="async"
             class="w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-slate-950/70"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 sm:py-28 flex flex-col items-center text-center space-y-8">
        <div class="inline-block bg-[#B91C1C] px-6 sm:px-10 py-3.5 sm:py-4">
            <h2 class="font-display font-bold text-xl sm:text-3xl text-white leading-tight">
                Pusat Aspirasi &amp; Dokumentasi Kelurahan Konda
            </h2>
        </div>

        <p class="text-base text-slate-200 max-w-2xl">
            Saluran pelaporan infrastruktur warga, arsip keterbukaan informasi publik (KIP), dan peta layanan Kabupaten Konawe Selatan {{ date('Y') }}.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <a href="{{ route('pengaduan.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3.5 bg-white text-slate-900 font-bold text-base hover:bg-[#FFB703] transition-colors">
                <span>Ajukan Aspirasi &amp; Aduan</span>
            </a>
            <a href="{{ route('dokumen.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3.5 bg-slate-900/90 hover:bg-slate-800 text-white font-semibold text-base transition-colors">
                <span>Unduh Dokumen Publik</span>
            </a>
        </div>
    </div>
</section>
