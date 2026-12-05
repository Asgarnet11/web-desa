<x-layouts.app :title="$berita->judul . ' - Kabar Konda'">
    <div class="bg-[#F4F8FD]">
    {{-- Rounded-Bottom Dark Editorial Article Hero --}}
    <section id="berita-article-hero" class="relative bg-[#0F172A] text-white overflow-hidden rounded-b-[28px] lg:rounded-b-[44px]">
        <div class="absolute inset-0">
            <img src="{{ $berita->foto ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1600&q=80' }}"
                 alt="{{ $berita->judul }}"
                 class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/85 via-[#0F172A]/90 to-[#0B1120]"></div>
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 pt-12 pb-20 sm:pt-16 sm:pb-24 space-y-5 text-center">
            <nav class="inline-flex flex-wrap items-center justify-center gap-2 text-xs text-slate-300">
                <a href="{{ route('landing') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="text-slate-500">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-white transition-colors">Warta Wilayah</a>
                <span class="text-slate-500">/</span>
                <span class="px-2.5 py-0.5 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 font-semibold">
                    {{ $berita->kategori ?? 'Warta Konda' }}
                </span>
            </nav>

            <h1 class="font-display font-bold text-2xl sm:text-4xl lg:text-[42px] text-white leading-tight">
                {{ $berita->judul }}
            </h1>

            <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-slate-300 pt-1">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-[#FFB703] text-[#0F172A] flex items-center justify-center font-bold text-[10px]">
                        KK
                    </span>
                    <span class="font-semibold text-white">{{ $berita->penulis ?? 'Tim Redaksi Kelurahan' }}</span>
                </div>
                <span class="text-slate-600">&bull;</span>
                <time datetime="{{ $berita->published_at?->toDateString() }}">
                    {{ $berita->published_at?->translatedFormat('d F Y') ?? 'Publikasi Resmi' }}
                </time>
            </div>
        </div>
    </section>

    {{-- Main Editorial Reading Surface (#F4F8FD) --}}
    <div class="bg-[#F4F8FD] pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 -mt-12 relative z-10 space-y-10">
            {{-- Crisp Framed Cover Photograph --}}
            <div class="rounded-2xl overflow-hidden aspect-[16/9] bg-slate-200 shadow-lg border-4 border-white">
                <img src="{{ $berita->foto ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1400&q=80' }}"
                     alt="{{ $berita->judul }}"
                     class="w-full h-full object-cover">
            </div>

            {{-- Article Body Sheet --}}
            <article class="bg-white rounded-2xl p-6 sm:p-10 lg:p-12 border border-slate-200/90 shadow-xs space-y-8">
                @if($berita->ringkasan)
                    <p class="text-base sm:text-lg font-medium text-slate-700 leading-relaxed pl-4 border-l-4 border-[#0284C7]">
                        {{ $berita->ringkasan }}
                    </p>
                @endif

                <div class="prose prose-slate max-w-none prose-headings:font-display prose-headings:font-bold prose-a:text-[#0284C7] leading-relaxed text-slate-700 text-sm sm:text-base whitespace-pre-line">
                    {{ $berita->konten }}
                </div>

                {{-- Share & Back Bar --}}
                <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-[#0284C7] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Indeks Warta
                    </a>

                    <div class="flex items-center gap-2">
                        <a href="https://wa.me/?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                            <span>Bagikan WhatsApp</span>
                        </a>
                        <button type="button"
                                onclick="navigator.clipboard.writeText(window.location.href); this.textContent='Tautan Disalin'; setTimeout(() => this.textContent='Salin Tautan', 2000);"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                            Salin Tautan
                        </button>
                    </div>
                </div>
            </article>
        </div>

        {{-- Related Articles Grid (3-Col Borderless Editorial Pattern) --}}
        @if(isset($beritaTerkait) && $beritaTerkait->isNotEmpty())
            <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 space-y-8">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <h2 class="font-display font-bold text-xl sm:text-2xl text-slate-900">Warta Terkait Lainnya</h2>
                    <a href="{{ route('berita.index') }}" class="text-xs font-semibold text-[#0284C7] hover:underline">Lihat Semua &rarr;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($beritaTerkait as $item)
                        <article class="group">
                            <a href="{{ route('berita.show', $item->slug) }}" class="flex flex-col space-y-3">
                                <div class="rounded-xl overflow-hidden aspect-[16/10] bg-slate-200">
                                    <img src="{{ $item->foto ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=900&q=80' }}"
                                         alt="{{ $item->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500">
                                </div>
                                <div class="flex items-center gap-2 text-[11px] font-medium text-slate-500">
                                    <span>{{ $item->published_at?->translatedFormat('d M Y') }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-sky-100 text-[#0284C7] font-semibold">{{ $item->kategori ?? 'Warta' }}</span>
                                </div>
                                <h3 class="font-display font-bold text-base text-slate-900 group-hover:text-[#0284C7] transition-colors leading-snug line-clamp-2">
                                    {{ $item->judul }}
                                </h3>
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
    </div>
</x-layouts.app>
