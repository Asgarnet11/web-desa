@props(['data'])

@php
    $wilayah = $data['wilayah'] ?? null;
    $kategoriList = $data['kategori_fasilitas'] ?? collect();
@endphp

<section id="peta" class="py-16 lg:py-24 bg-[#F4F8FD]">
    <div id="fasilitas" class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
                    Peta Fasilitas &amp; Wilayah
                </h2>
                <p class="text-base text-slate-700 max-w-2xl leading-relaxed">
                    Jelajahi sebaran titik fasilitas pendidikan, kesehatan, peribadatan, ekonomi, serta batas administratif Kelurahan Konda.
                </p>
            </div>

            <a href="{{ route('peta.index') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-[#1B4332] hover:bg-[#0F172A] text-white text-sm font-semibold transition-colors self-start sm:self-auto whitespace-nowrap">
                <span>Buka Peta Lengkap</span>
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-sm">
            <button type="button"
                    data-landing-category="all"
                    class="landing-cat-btn px-4 py-2 font-semibold transition-colors bg-[#0284C7] text-white cursor-pointer">
                Semua Kategori
            </button>
            @foreach($kategoriList as $kat)
                <button type="button"
                        data-landing-category="{{ $kat->id }}"
                        class="landing-cat-btn px-4 py-2 font-medium transition-colors bg-white hover:bg-slate-100 text-slate-800 inline-flex items-center gap-2 cursor-pointer">
                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color: {{ $kat->warna }};"></span>
                    <span>{{ $kat->nama }}</span>
                </button>
            @endforeach
        </div>

        <div class="relative overflow-hidden bg-slate-200 h-[480px] sm:h-[520px]">
            <div id="landing-map"
                 class="w-full h-full z-10"
                 data-lat="{{ $wilayah?->lat ?? -4.124444 }}"
                 data-lng="{{ $wilayah?->lng ?? 122.440278 }}">
            </div>

            <div class="absolute top-4 right-4 z-20 flex items-center gap-1 bg-white p-1.5">
                <button type="button"
                        id="landing-basemap-streets"
                        class="px-3 py-1.5 text-sm font-semibold bg-[#0284C7] text-white transition-colors cursor-pointer"
                        title="Peta Jalan">
                    Jalan
                </button>
                <button type="button"
                        id="landing-basemap-satellite"
                        class="px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                        title="Citra Satelit">
                    Satelit
                </button>
                <button type="button"
                        id="landing-fit-bounds-btn"
                        class="p-2 text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                        title="Fokuskan Ulang Wilayah"
                        aria-label="Fokuskan Ulang Wilayah">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                </button>
            </div>

            <div class="hidden sm:block absolute bottom-4 left-4 z-20 bg-white p-4 text-sm space-y-1.5 max-w-xs">
                <div class="font-bold text-slate-900 flex items-center justify-between gap-4">
                    <span>Keterangan Spasial</span>
                    <a href="{{ route('peta.index') }}" class="text-sm font-semibold text-[#0369A1] hover:underline">Detail</a>
                </div>
                <p class="text-sm text-slate-700">Batas administratif &amp; titik lokasi fasilitas Kelurahan Konda.</p>
            </div>
        </div>
    </div>
</section>
