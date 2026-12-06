@php
    $slides = [
        [
            'bg' => '/images/editorial/kantor-kelurahan-dulalowo-timur.jpg',
            'alt' => 'Gedung pelayanan administrasi pemerintahan kelurahan di Indonesia',
            'headline' => 'Melayani Warga Kelurahan Konda',
            'desc' => 'Pusat administrasi publik bebas biaya, pemetaan fasilitas wilayah, serta informasi pembangunan Kecamatan Konda yang transparan.',
            'primary_btn_text' => 'Ajukan Layanan Surat',
            'primary_btn_url' => route('layanan.index'),
            'secondary_btn_text' => 'Unduh Dokumen Publik',
            'secondary_btn_url' => route('dokumen.index'),
        ],
        [
            'bg' => '/images/editorial/south-sulawesi-indonesia-mountains.jpg',
            'alt' => 'Lanskap perbukitan hijau dan pemukiman di Sulawesi',
            'headline' => 'Tertata dan Terbuka Data',
            'desc' => 'Akses Satu Data kependudukan, peta batas administratif tujuh RW, serta daftar sarana pendidikan dan kesehatan terdekat.',
            'primary_btn_text' => 'Buka Peta Wilayah',
            'primary_btn_url' => route('peta.index'),
            'secondary_btn_text' => 'Portal Satu Data',
            'secondary_btn_url' => route('satu-data.index'),
        ],
        [
            'bg' => '/images/editorial/farmer-harvesting-rice-kampung-rawa-2014-06.jpg',
            'alt' => 'Petani memanen hasil pertanian di lahan persawahan',
            'headline' => 'Ekonomi Warga Tumbuh Mandiri',
            'desc' => 'Direktori pelaku usaha mikro lokal, sentra kerajinan anyaman rotan, hingga pekarangan pangan lestari Kelurahan Konda.',
            'primary_btn_text' => 'Jelajahi UMKM Lokal',
            'primary_btn_url' => route('umkm.index'),
            'secondary_btn_text' => 'Baca Kabar Warga',
            'secondary_btn_url' => route('berita.index'),
        ],
    ];
@endphp

<div class="relative bg-[#0F172A]" id="hero-carousel-container">
    <section class="relative min-h-[540px] lg:min-h-[620px] flex items-center overflow-hidden bg-[#0F172A]">
        @foreach($slides as $index => $slide)
            <div class="hero-bg-slide absolute inset-0 z-0 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}" data-slide="{{ $index }}">
                <img src="{{ $slide['bg'] }}"
                     alt="{{ $slide['alt'] }}"
                     @if($index === 0) fetchpriority="high" @else loading="lazy" @endif
                     decoding="async"
                     class="w-full h-full object-cover object-center">
                <div class="absolute inset-0 bg-slate-950/65"></div>
            </div>
        @endforeach

        <button id="hero-prev-btn" type="button" aria-label="Slide Sebelumnya"
                class="hidden sm:flex absolute left-4 lg:left-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-slate-950/75 hover:bg-[#FFB703] text-white hover:text-[#0F172A] items-center justify-center transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button id="hero-next-btn" type="button" aria-label="Slide Berikutnya"
                class="hidden sm:flex absolute right-4 lg:right-6 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-slate-950/75 hover:bg-[#FFB703] text-white hover:text-[#0F172A] items-center justify-center transition-colors cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Always-Visible Single H1 & Text Content Updated Cleanly Across Slides --}}
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-20 lg:px-20 py-16 sm:py-20 lg:py-24 w-full">
            <div class="max-w-2xl space-y-6">
                <h1 id="hero-headline" class="font-display font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-[1.08] tracking-tight max-w-[16ch]">
                    {{ $slides[0]['headline'] }}
                </h1>

                <p id="hero-desc" class="text-base sm:text-lg text-slate-100 max-w-xl leading-relaxed">
                    {{ $slides[0]['desc'] }}
                </p>

                <div class="flex flex-wrap items-center gap-5 pt-1">
                    <a id="hero-primary-btn"
                       href="{{ $slides[0]['primary_btn_url'] }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#FFB703] hover:bg-amber-400 text-[#0F172A] font-bold text-base transition-colors">
                        {{ $slides[0]['primary_btn_text'] }}
                    </a>
                    <a id="hero-secondary-btn"
                       href="{{ $slides[0]['secondary_btn_url'] }}"
                       class="inline-flex items-center gap-1.5 text-white font-semibold text-base underline underline-offset-8 decoration-2 hover:text-[#FFB703] transition-colors">
                        {{ $slides[0]['secondary_btn_text'] }}
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-2.5 mt-10">
                @foreach($slides as $index => $slide)
                    <button type="button"
                            data-slide="{{ $index }}"
                            class="hero-dot h-2 transition-all cursor-pointer {{ $index === 0 ? 'w-8 bg-[#FFB703]' : 'w-2.5 bg-white/40 hover:bg-white/75' }}"
                            aria-label="Pilih slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const slidesData = @json($slides);
    let currentSlide = 0;
    const totalSlides = slidesData.length;
    let autoSlideInterval = null;

    const bgSlides = document.querySelectorAll('.hero-bg-slide');
    const headlineEl = document.getElementById('hero-headline');
    const descEl = document.getElementById('hero-desc');
    const primaryBtnEl = document.getElementById('hero-primary-btn');
    const secondaryBtnEl = document.getElementById('hero-secondary-btn');
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.getElementById('hero-prev-btn');
    const nextBtn = document.getElementById('hero-next-btn');
    const container = document.getElementById('hero-carousel-container');

    function goToSlide(index) {
        currentSlide = (index + totalSlides) % totalSlides;
        const active = slidesData[currentSlide];

        bgSlides.forEach((bg, idx) => {
            bg.classList.toggle('opacity-100', idx === currentSlide);
            bg.classList.toggle('opacity-0', idx !== currentSlide);
            bg.classList.toggle('pointer-events-none', idx !== currentSlide);
        });

        if (headlineEl) headlineEl.textContent = active.headline;
        if (descEl) descEl.textContent = active.desc;
        if (primaryBtnEl) {
            primaryBtnEl.textContent = active.primary_btn_text;
            primaryBtnEl.href = active.primary_btn_url;
        }
        if (secondaryBtnEl) {
            secondaryBtnEl.textContent = active.secondary_btn_text;
            secondaryBtnEl.href = active.secondary_btn_url;
        }

        dots.forEach((dot, idx) => {
            if (idx === currentSlide) {
                dot.classList.add('w-8', 'bg-[#FFB703]');
                dot.classList.remove('w-2.5', 'bg-white/40');
            } else {
                dot.classList.remove('w-8', 'bg-[#FFB703]');
                dot.classList.add('w-2.5', 'bg-white/40');
            }
        });
    }

    function startAutoSlide() {
        stopAutoSlide();
        autoSlideInterval = setInterval(() => goToSlide(currentSlide + 1), 6500);
    }

    function stopAutoSlide() {
        if (autoSlideInterval) clearInterval(autoSlideInterval);
    }

    prevBtn?.addEventListener('click', () => { goToSlide(currentSlide - 1); startAutoSlide(); });
    nextBtn?.addEventListener('click', () => { goToSlide(currentSlide + 1); startAutoSlide(); });
    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            goToSlide(parseInt(dot.dataset.slide, 10));
            startAutoSlide();
        });
    });

    if (container) {
        container.addEventListener('mouseenter', stopAutoSlide);
        container.addEventListener('mouseleave', startAutoSlide);
    }

    startAutoSlide();
});
</script>
