@props(['data'])

@php
    $umkmList = $data['umkm'] ?? collect();
    $resolveUmkmPhoto = function ($u) {
        $foto = (string) ($u->foto ?? '');
        if ($foto !== '' && !str_contains($foto, 'images.unsplash.com')) {
            return str_starts_with($foto, 'http') || str_starts_with($foto, '/') ? $foto : asset('storage/' . $foto);
        }
        $kat = strtolower((string) ($u->kategori ?? ''));
        $nama = strtolower((string) ($u->nama_usaha ?? ''));
        if (str_contains($nama, 'rotan') || str_contains($kat, 'kerajinan')) {
            return '/images/editorial/rattan-weaving-in-tbulan-2023-04-14.jpg';
        }
        if (str_contains($nama, 'kopi') || str_contains($kat, 'kuliner')) {
            return '/images/editorial/roasted-coffee-beans.jpg';
        }
        if (str_contains($nama, 'hidroponik') || str_contains($kat, 'pertanian')) {
            return '/images/editorial/hydroponic-g11.jpg';
        }
        return '/images/editorial/pkl-pasar-purbalingga.jpg';
    };
@endphp

<section id="umkm" class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
                    Sentra UMKM &amp; Potensi Lokal
                </h2>
                <p class="text-base text-slate-700 leading-relaxed">
                    Produk karya warga Konda mulai dari sangrai kopi daerah, anyaman rotan alami, hingga hasil pertanian hortikultura.
                </p>
            </div>

            <a href="{{ route('umkm.index') }}" class="text-base font-semibold text-[#1B4332] underline underline-offset-8 decoration-2 hover:text-[#0284C7] transition-colors self-start md:self-auto whitespace-nowrap">
                Katalog Semua Produk
            </a>
        </div>

        {{-- Borderless Editorial UMKM Showcase (Zero Floating Badges or Repeated Dark Pill Buttons) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($umkmList as $u)
                <article class="flex flex-col space-y-4">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $resolveUmkmPhoto($u) }}"
                             alt="{{ $u->nama_usaha }}"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover">
                    </div>

                    <div class="space-y-2 flex-1">
                        <p class="text-sm font-semibold text-[#0369A1]">
                            {{ $u->kategori }} &middot; {{ $u->nama_pemilik ?? 'Warga Konda' }}
                        </p>
                        <h3 class="font-display font-bold text-xl text-slate-900 leading-snug">
                            {{ $u->nama_usaha }}
                        </h3>
                        <p class="text-base text-slate-700 line-clamp-3 leading-relaxed">
                            {{ $u->deskripsi }}
                        </p>
                    </div>

                    @if($u->kontak_wa)
                        <div>
                            <a href="https://wa.me/62{{ ltrim($u->kontak_wa, '0') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-sm font-bold text-[#1B4332] underline underline-offset-4 hover:text-[#0284C7] transition-colors">
                                <span>Hubungi via WhatsApp</span>
                            </a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
