@php
    $defaultGaleri = [
        [
            'judul' => 'Musyawarah Perencanaan Pembangunan Kelurahan',
            'kategori' => 'MUSRENBANG 2026',
            'keterangan' => 'Penyerapan aspirasi prioritas infrastruktur lingkungan dari seluruh ketua RW dan tokoh masyarakat.',
            'file_url' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'judul' => 'Kerja Bakti Normalisasi Saluran Drainase',
            'kategori' => 'GOTONG ROYONG',
            'keterangan' => 'Kolaborasi perangkat kelurahan dan warga RW 01 menjaga kebersihan jalur utama lingkungan.',
            'file_url' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'judul' => 'Pelayanan Terpadu & Posyandu Balita',
            'kategori' => 'LAYANAN WARGA',
            'keterangan' => 'Pemeriksaan kesehatan rutin balita, lansia, serta konsultasi gizi keluarga di balai kelurahan.',
            'file_url' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'judul' => 'Gerakan Pangan & UMKM Ekonomi Kreatif',
            'kategori' => 'EKONOMI LOKAL',
            'keterangan' => 'Pemasaran produk unggulan warga mulai dari olahan kopi lokal hingga kerajinan tangan Konda.',
            'file_url' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'judul' => 'Apel Siaga Trantib & Mitigasi Wilayah',
            'kategori' => 'KEAMANAN WILAYAH',
            'keterangan' => 'Koordinasi berkala Bhabinkamtibmas, Babinsa, dan Linmas untuk ketertiban lingkungan.',
            'file_url' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80',
        ],
    ];

    $dbGaleri = collect($data['galeri'] ?? [])->map(function ($g) {
        $url = data_get($g, 'file_url');
        if ($url && !str_starts_with($url, 'http') && !str_starts_with($url, '/')) {
            $url = asset('storage/' . $url);
        }

        return [
            'judul' => data_get($g, 'judul', 'Dokumentasi Kegiatan'),
            'kategori' => strtoupper((string) (data_get($g, 'kategori') ?: 'DOKUMENTASI KONDA')),
            'keterangan' => data_get($g, 'keterangan', 'Dokumentasi resmi kegiatan pemerintahan dan masyarakat Kelurahan Konda.'),
            'file_url' => $url ?: 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=900&q=80',
        ];
    });

    $coverflowItems = $dbGaleri->values();
    if ($coverflowItems->count() < 5) {
        foreach ($defaultGaleri as $fallback) {
            if ($coverflowItems->count() >= 5) {
                break;
            }
            $coverflowItems->push($fallback);
        }
    }
    $coverflowItems = $coverflowItems->take(7)->values();
@endphp

<section id="galeri" class="bg-[#111827] text-white pt-16 sm:pt-20 pb-12 sm:pb-16 overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        {{-- Crisp Minimal Editorial Header (Matching Dark Coverflow Reference) --}}
        <div class="text-center space-y-2">
            <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#FFB703]">
                Dokumentasi Visual Wilayah
            </p>
            <h2 class="font-display font-bold text-xl sm:text-2xl uppercase tracking-[0.18em] text-white">
                Galeri Kegiatan Warga
            </h2>
        </div>

        {{-- Interactive 5-Card Overlapping Coverflow Stage --}}
        <div id="galeri-coverflow"
             class="relative max-w-5xl mx-auto"
             tabindex="0"
             aria-label="Karosel Dokumentasi Foto Kelurahan Konda">

            {{-- Prev Control --}}
            <button type="button"
                    id="galeri-prev-btn"
                    aria-label="Foto sebelumnya"
                    class="absolute left-0 sm:left-2 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-slate-900/75 hover:bg-[#B91C1C] text-white border border-white/15 backdrop-blur-xs flex items-center justify-center transition-all shadow-lg cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            {{-- Next Control --}}
            <button type="button"
                    id="galeri-next-btn"
                    aria-label="Foto berikutnya"
                    class="absolute right-0 sm:right-2 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-slate-900/75 hover:bg-[#B91C1C] text-white border border-white/15 backdrop-blur-xs flex items-center justify-center transition-all shadow-lg cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            {{-- Coverflow Cards Stage --}}
            <div id="galeri-coverflow-track"
                 class="relative h-[370px] sm:h-[430px] flex items-center justify-center select-none overflow-visible">
                @foreach($coverflowItems as $idx => $item)
                    <article data-coverflow-index="{{ $idx }}"
                             data-judul="{{ $item['judul'] }}"
                             data-keterangan="{{ $item['keterangan'] }}"
                             class="coverflow-card absolute w-[220px] sm:w-[255px] md:w-[270px] h-[335px] sm:h-[390px] rounded-xl overflow-hidden bg-slate-800 border border-white/15 shadow-2xl transition-all duration-500 ease-out cursor-pointer">
                        <img src="{{ $item['file_url'] }}"
                             alt="{{ $item['judul'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">

                        {{-- Top Crimson Tag Ribbon (Fidelity to Reference) --}}
                        <div class="absolute top-3.5 inset-x-3 flex justify-center pointer-events-none">
                            <span class="bg-[#B91C1C] text-white text-[10px] sm:text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded shadow-md truncate max-w-full">
                                {{ $item['kategori'] }}
                            </span>
                        </div>

                        {{-- Subtle Dark Vignette & Title --}}
                        <div class="coverflow-caption absolute inset-x-0 bottom-0 p-4 pt-12 bg-gradient-to-t from-slate-950/95 via-slate-950/60 to-transparent transition-opacity duration-300">
                            <h3 class="font-display font-bold text-sm sm:text-base text-white leading-snug line-clamp-2">
                                {{ $item['judul'] }}
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Active Caption & Slide Indicators --}}
            <div class="mt-4 text-center max-w-xl mx-auto px-4 space-y-3">
                <p id="galeri-active-desc" class="text-xs sm:text-sm text-slate-300 leading-relaxed min-h-[2.5rem]">
                    {{ $coverflowItems[min(2, $coverflowItems->count() - 1)]['keterangan'] ?? '' }}
                </p>

                <div class="flex items-center justify-center gap-2" id="galeri-coverflow-dots">
                    @foreach($coverflowItems as $idx => $item)
                        <button type="button"
                                data-dot-index="{{ $idx }}"
                                aria-label="Pilih foto {{ $idx + 1 }}"
                                class="coverflow-dot h-1.5 rounded-full transition-all duration-300 bg-white/30 w-2 cursor-pointer"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const stage = document.getElementById('galeri-coverflow');
    if (!stage) return;

    const cards = Array.from(stage.querySelectorAll('.coverflow-card'));
    const dots = Array.from(stage.querySelectorAll('.coverflow-dot'));
    const descEl = document.getElementById('galeri-active-desc');
    const prevBtn = document.getElementById('galeri-prev-btn');
    const nextBtn = document.getElementById('galeri-next-btn');
    const total = cards.length;
    if (total === 0) return;

    let activeIndex = total >= 5 ? 2 : Math.floor(total / 2);

    function circularOffset(index, current) {
        let diff = index - current;
        if (diff > total / 2) diff -= total;
        if (diff < -total / 2) diff += total;
        return diff;
    }

    function renderCoverflow() {
        const isDesktop = window.innerWidth >= 640;

        cards.forEach((card, index) => {
            const offset = circularOffset(index, activeIndex);
            const absOffset = Math.abs(offset);
            const caption = card.querySelector('.coverflow-caption');

            if (absOffset === 0) {
                card.style.transform = 'translateX(0px) scale(1)';
                card.style.zIndex = '30';
                card.style.opacity = '1';
                card.style.filter = 'brightness(1)';
                card.style.pointerEvents = 'auto';
                card.classList.add('ring-2', 'ring-white/30');
                if (caption) caption.style.opacity = '1';
            } else if (absOffset === 1) {
                const stepX = isDesktop ? 168 : 88;
                card.style.transform = `translateX(${offset * stepX}px) scale(0.86)`;
                card.style.zIndex = '20';
                card.style.opacity = isDesktop ? '0.94' : '0.78';
                card.style.filter = 'brightness(0.72)';
                card.style.pointerEvents = 'auto';
                card.classList.remove('ring-2', 'ring-white/30');
                if (caption) caption.style.opacity = '0.65';
            } else if (absOffset === 2) {
                const stepX = isDesktop ? 152 : 76;
                card.style.transform = `translateX(${offset * stepX}px) scale(0.74)`;
                card.style.zIndex = '10';
                card.style.opacity = isDesktop ? '0.68' : '0';
                card.style.filter = 'brightness(0.5)';
                card.style.pointerEvents = isDesktop ? 'auto' : 'none';
                card.classList.remove('ring-2', 'ring-white/30');
                if (caption) caption.style.opacity = '0';
            } else {
                card.style.transform = `translateX(${offset > 0 ? 340 : -340}px) scale(0.65)`;
                card.style.zIndex = '5';
                card.style.opacity = '0';
                card.style.pointerEvents = 'none';
                card.classList.remove('ring-2', 'ring-white/30');
            }
        });

        dots.forEach((dot, idx) => {
            if (idx === activeIndex) {
                dot.classList.add('w-7', 'bg-[#B91C1C]');
                dot.classList.remove('w-2', 'bg-white/30');
            } else {
                dot.classList.remove('w-7', 'bg-[#B91C1C]');
                dot.classList.add('w-2', 'bg-white/30');
            }
        });

        if (descEl && cards[activeIndex]) {
            descEl.textContent = cards[activeIndex].dataset.keterangan || '';
        }
    }

    function goTo(idx) {
        activeIndex = (idx + total) % total;
        renderCoverflow();
    }

    cards.forEach((card, idx) => {
        card.addEventListener('click', () => goTo(idx));
    });
    dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => goTo(idx));
    });
    prevBtn?.addEventListener('click', () => goTo(activeIndex - 1));
    nextBtn?.addEventListener('click', () => goTo(activeIndex + 1));

    stage.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') goTo(activeIndex - 1);
        if (e.key === 'ArrowRight') goTo(activeIndex + 1);
    });

    let touchStartX = null;
    stage.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0]?.clientX ?? null;
    }, { passive: true });
    stage.addEventListener('touchend', (e) => {
        if (touchStartX === null) return;
        const deltaX = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
        if (Math.abs(deltaX) > 40) {
            goTo(deltaX > 0 ? activeIndex - 1 : activeIndex + 1);
        }
        touchStartX = null;
    }, { passive: true });

    window.addEventListener('resize', renderCoverflow);
    renderCoverflow();
});
</script>
@endpush
