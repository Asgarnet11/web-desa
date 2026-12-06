@php
    $defaultGaleri = [
        [
            'judul' => 'Gotong Royong Pembangunan Fasilitas Lingkungan',
            'kategori' => 'GOTONG ROYONG',
            'keterangan' => 'Kolaborasi warga bekerja bakti bersama membersihkan saluran dan merawat sarana lingkungan.',
            'file_url' => '/images/editorial/gotong-royong-santri.jpg',
        ],
        [
            'judul' => 'Aktivitas Pasar Rakyat & Ekonomi Warga',
            'kategori' => 'EKONOMI WARGA',
            'keterangan' => 'Transaksi produk harian pelaku usaha kecil serta pedagang lokal di lingkungan masyarakat.',
            'file_url' => '/images/editorial/pkl-pasar-purbalingga.jpg',
        ],
        [
            'judul' => 'Pelatihan & Produksi Anyaman Rotan Konda',
            'kategori' => 'KERAJINAN LOKAL',
            'keterangan' => 'Karya tangan perajin rotan dan bambu lokal untuk keranjang dan wadah ramah lingkungan.',
            'file_url' => '/images/editorial/rattan-baskets-davao-city-d.jpg',
        ],
        [
            'judul' => 'Panen & Ketahanan Pangan Pekarangan',
            'kategori' => 'KETAHANAN PANGAN',
            'keterangan' => 'Aktivitas petani dan kelompok tani warga menjaga produktivitas hasil bumi daerah.',
            'file_url' => '/images/editorial/indonesia-farmer-on-a-bicycle-01.jpg',
        ],
        [
            'judul' => 'Panorama Wilayah Perbukitan Sulawesi',
            'kategori' => 'WILAYAH KONDA',
            'keterangan' => 'Bentang alam hijau mendukung pertanian dan pemukiman masyarakat Kecamatan Konda.',
            'file_url' => '/images/editorial/south-sulawesi-indonesia-mountains.jpg',
        ],
    ];

    $dbGaleri = collect($data['galeri'] ?? [])->map(function ($g) {
        $url = data_get($g, 'file_url');
        if ($url && str_contains($url, 'images.unsplash.com')) {
            $url = null;
        }
        if ($url && !str_starts_with($url, 'http') && !str_starts_with($url, '/')) {
            $url = asset('storage/' . $url);
        }

        return [
            'judul' => data_get($g, 'judul', 'Dokumentasi Kegiatan'),
            'kategori' => strtoupper((string) (data_get($g, 'kategori') ?: 'DOKUMENTASI')),
            'keterangan' => data_get($g, 'keterangan', 'Dokumentasi resmi kegiatan pemerintahan dan masyarakat Kelurahan Konda.'),
            'file_url' => $url ?: '/images/editorial/gotong-royong-santri.jpg',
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
        <div class="text-center space-y-2">
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-white">
                Galeri Kegiatan Warga
            </h2>
            <p class="text-base text-slate-300">
                Arsip dokumentasi aktivitas sosial, gotong royong, dan ekonomi lokal masyarakat.
            </p>
        </div>

        <div id="galeri-coverflow"
             class="relative max-w-5xl mx-auto"
             tabindex="0"
             aria-label="Karosel Dokumentasi Foto Kelurahan Konda">

            <button type="button"
                    id="galeri-prev-btn"
                    aria-label="Foto sebelumnya"
                    class="absolute left-0 sm:left-2 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-12 sm:h-12 bg-slate-900/90 hover:bg-[#B91C1C] text-white flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <button type="button"
                    id="galeri-next-btn"
                    aria-label="Foto berikutnya"
                    class="absolute right-0 sm:right-2 top-1/2 -translate-y-1/2 z-40 w-10 h-10 sm:w-12 sm:h-12 bg-slate-900/90 hover:bg-[#B91C1C] text-white flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <div id="galeri-coverflow-track"
                 class="relative h-[370px] sm:h-[430px] flex items-center justify-center select-none overflow-visible">
                @foreach($coverflowItems as $idx => $item)
                    <article data-coverflow-index="{{ $idx }}"
                             data-judul="{{ $item['judul'] }}"
                             data-keterangan="{{ $item['keterangan'] }}"
                             class="coverflow-card absolute w-[220px] sm:w-[255px] md:w-[270px] h-[335px] sm:h-[390px] overflow-hidden bg-slate-800 transition-all duration-500 ease-out cursor-pointer">
                        <img src="{{ $item['file_url'] }}"
                             alt="{{ $item['judul'] }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">

                        <div class="coverflow-caption absolute inset-x-0 bottom-0 p-4 pt-12 bg-slate-950/85 transition-opacity duration-300">
                            <h3 class="font-display font-bold text-sm sm:text-base text-white leading-snug line-clamp-2">
                                {{ $item['judul'] }}
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4 text-center max-w-xl mx-auto px-4 space-y-3">
                <p id="galeri-active-desc" class="text-sm sm:text-base text-slate-200 leading-relaxed min-h-[2.5rem]">
                    {{ $coverflowItems[min(2, $coverflowItems->count() - 1)]['keterangan'] ?? '' }}
                </p>

                <div class="flex items-center justify-center gap-2" id="galeri-coverflow-dots">
                    @foreach($coverflowItems as $idx => $item)
                        <button type="button"
                                data-dot-index="{{ $idx }}"
                                aria-label="Pilih foto {{ $idx + 1 }}"
                                class="coverflow-dot h-2 transition-all duration-300 bg-white/30 w-2 cursor-pointer"></button>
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
                if (caption) caption.style.opacity = '1';
            } else if (absOffset === 1) {
                const stepX = isDesktop ? 168 : 88;
                card.style.transform = `translateX(${offset * stepX}px) scale(0.86)`;
                card.style.zIndex = '20';
                card.style.opacity = isDesktop ? '0.94' : '0.78';
                card.style.filter = 'brightness(0.72)';
                card.style.pointerEvents = 'auto';
                if (caption) caption.style.opacity = '0.65';
            } else if (absOffset === 2) {
                const stepX = isDesktop ? 152 : 76;
                card.style.transform = `translateX(${offset * stepX}px) scale(0.74)`;
                card.style.zIndex = '10';
                card.style.opacity = isDesktop ? '0.68' : '0';
                card.style.filter = 'brightness(0.5)';
                card.style.pointerEvents = isDesktop ? 'auto' : 'none';
                if (caption) caption.style.opacity = '0';
            } else {
                card.style.transform = `translateX(${offset > 0 ? 340 : -340}px) scale(0.65)`;
                card.style.zIndex = '5';
                card.style.opacity = '0';
                card.style.pointerEvents = 'none';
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

    cards.forEach((card, idx) => card.addEventListener('click', () => goTo(idx)));
    dots.forEach((dot, idx) => dot.addEventListener('click', () => goTo(idx)));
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
        if (Math.abs(deltaX) > 40) goTo(deltaX > 0 ? activeIndex - 1 : activeIndex + 1);
        touchStartX = null;
    }, { passive: true });

    window.addEventListener('resize', renderCoverflow);
    renderCoverflow();
});
</script>
@endpush
