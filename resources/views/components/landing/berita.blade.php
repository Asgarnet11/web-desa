@props(['data'])

@php
    $beritaList = $data['berita'] ?? collect();
    $beritaUtama = $beritaList->first();
    $beritaLain = $beritaList->slice(1, 2);
    $agendaList = $data['agenda'] ?? collect();
    $resolveBeritaPhoto = function ($b) {
        $foto = (string) ($b->foto ?? '');
        if ($foto !== '' && !str_contains($foto, 'images.unsplash.com')) {
            return str_starts_with($foto, 'http') || str_starts_with($foto, '/') ? $foto : asset('storage/' . $foto);
        }
        return '/images/editorial/farmer-harvesting-rice-kampung-rawa-2014-06.jpg';
    };
@endphp

<section id="berita" class="py-16 lg:py-24 bg-[#F4F8FD]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
                Berita Terkini &amp; Agenda
            </h2>

            <a href="{{ route('berita.index') }}" class="text-base font-semibold text-[#1B4332] underline underline-offset-8 decoration-2 hover:text-[#0284C7] transition-colors self-start md:self-auto whitespace-nowrap">
                Arsip Berita Lengkap
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            @if($beritaUtama)
                <article class="lg:col-span-5 bg-white flex flex-col justify-between">
                    <div>
                        <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                            <img src="{{ $resolveBeritaPhoto($beritaUtama) }}"
                                 alt="{{ $beritaUtama->judul }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-7 space-y-3">
                            <p class="text-sm text-slate-600 font-medium">
                                <span class="text-[#0369A1] font-semibold">{{ $beritaUtama->kategori }}</span>
                                &middot; {{ $beritaUtama->published_at?->translatedFormat('d F Y') }}
                            </p>
                            <h3 class="font-display font-bold text-xl text-slate-900 leading-snug">
                                <a href="{{ route('berita.show', $beritaUtama->slug) }}" class="hover:text-[#0284C7] transition-colors">
                                    {{ $beritaUtama->judul }}
                                </a>
                            </h3>
                            <p class="text-base text-slate-700 line-clamp-3 leading-relaxed">
                                {{ $beritaUtama->ringkasan }}
                            </p>
                        </div>
                    </div>
                    <div class="px-7 pb-7">
                        <a href="{{ route('berita.show', $beritaUtama->slug) }}" class="text-sm font-bold text-[#1B4332] underline underline-offset-4 hover:text-[#0284C7]">
                            Baca Selengkapnya
                        </a>
                    </div>
                </article>
            @endif

            <div class="lg:col-span-4 space-y-6">
                @foreach($beritaLain as $b)
                    <article class="bg-white p-6 space-y-2.5">
                        <p class="text-sm text-slate-600 font-medium">
                            <span class="text-[#0369A1] font-semibold">{{ $b->kategori }}</span>
                            &middot; {{ $b->published_at?->translatedFormat('d M Y') }}
                        </p>
                        <h3 class="font-display font-bold text-lg text-slate-900 leading-snug">
                            <a href="{{ route('berita.show', $b->slug) }}" class="hover:text-[#0284C7] transition-colors">
                                {{ $b->judul }}
                            </a>
                        </h3>
                        <p class="text-base text-slate-700 line-clamp-2 leading-relaxed">
                            {{ $b->ringkasan }}
                        </p>
                    </article>
                @endforeach
            </div>

            <div class="lg:col-span-3 bg-white p-6 space-y-5">
                <h3 class="font-display font-bold text-lg text-slate-900">Agenda Warga</h3>

                <div class="space-y-4">
                    @forelse($agendaList as $agenda)
                        <div class="flex items-start gap-3.5 p-3.5 bg-[#F4F8FD]">
                            <div class="w-12 h-12 bg-[#0F172A] text-white flex-shrink-0 flex flex-col items-center justify-center text-center">
                                <span class="text-sm font-bold leading-none">{{ $agenda->tanggal_mulai->format('d') }}</span>
                                <span class="text-sm leading-none">{{ $agenda->tanggal_mulai->format('M') }}</span>
                            </div>
                            <div class="space-y-1">
                                <h4 class="font-display font-bold text-sm text-slate-900 leading-snug">
                                    {{ $agenda->judul }}
                                </h4>
                                <p class="text-sm text-slate-700">{{ $agenda->lokasi }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada agenda terdekat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
