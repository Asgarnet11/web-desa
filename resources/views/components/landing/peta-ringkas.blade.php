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

        <div class="flex flex-wrap items-center gap-1.5 text-[13px]">
            <button type="button"
                    data-landing-category="all"
                    class="landing-cat-btn px-3 py-1.5 font-semibold transition-colors bg-[#0369A1] text-white cursor-pointer whitespace-nowrap">
                Semua Kategori
            </button>
            @foreach($kategoriList as $kat)
                <button type="button"
                        data-landing-category="{{ $kat->id }}"
                        class="landing-cat-btn px-3 py-1.5 font-medium transition-colors bg-white hover:bg-slate-100 text-slate-800 inline-flex items-center gap-2 cursor-pointer whitespace-nowrap">
                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color: {{ $kat->warna }};"></span>
                    <span>{{ $kat->nama }}</span>
                </button>
            @endforeach
        </div>

        <div>
            <div class="relative overflow-hidden bg-slate-200 h-[480px] sm:h-[520px]">
                <div id="landing-map"
                     class="w-full h-full z-10"
                     data-lat="{{ $wilayah?->lat ?? -4.096720 }}"
                     data-lng="{{ $wilayah?->lng ?? 122.455370 }}">
                </div>

                <div class="absolute top-4 right-4 z-20 flex items-center gap-1 bg-white p-1.5">
                    <button type="button"
                            id="landing-basemap-streets"
                            class="px-3 py-1.5 text-sm font-semibold bg-[#0369A1] text-white transition-colors cursor-pointer"
                            title="Peta Jalan">
                        Jalan
                    </button>
                    <button type="button"
                            id="landing-basemap-satellite"
                            class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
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
            </div>

            <div class="bg-white px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-700">
                    <span class="inline-flex items-center gap-2 font-medium text-slate-900">
                        <span class="w-5 border-t-[3px] border-dashed border-[#047857] inline-block"></span>
                        <span>Batas Kelurahan Konda ({{ number_format((float) ($wilayah?->luas ?? 14.11), 2, ',', '.') }} km²)</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#0284C7] inline-block"></span>
                        <span>Titik Fasilitas Publik Terverifikasi</span>
                    </span>
                </div>
                <a href="{{ route('peta.index') }}" class="font-semibold text-[#0369A1] hover:underline whitespace-nowrap">
                    Lihat Peta &amp; Legenda Lengkap
                </a>
            </div>
        </div>
    </div>
</section>
