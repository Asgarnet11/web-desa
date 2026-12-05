<x-layouts.app title="Kabar & Berita - Kelurahan Konda">
    <div class="bg-[#F4F8FD]">
    {{-- Rounded-Bottom Dark Photo Hero Header (Editorial Magazine Rhythm) --}}
    <section class="relative bg-[#0F172A] text-white overflow-hidden rounded-b-[28px] lg:rounded-b-[44px] shadow-sm">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=1800&q=80"
                 alt="Balai Kelurahan Konda"
                 class="w-full h-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/85 via-[#0F172A]/80 to-[#0B1120]/95"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20 text-center space-y-5">
            <nav class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-widest text-sky-300/90">
                <a href="{{ route('landing') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="text-slate-500">/</span>
                <span class="text-[#FFB703]">Warta Wilayah</span>
            </nav>

            <h1 class="font-display font-bold text-3xl sm:text-5xl text-white tracking-tight max-w-3xl mx-auto leading-tight">
                Warta &amp; Kabar Terkini Konda
            </h1>

            <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Laporan pembangunan wilayah, pengumuman resmi pemerintah kelurahan, dan jadwal agenda kemasyarakatan secara terbuka.
            </p>

            {{-- Compact Integrated Search Bar --}}
            <form action="{{ route('berita.index') }}" method="GET" class="max-w-xl mx-auto pt-2">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="flex items-center bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-1.5 focus-within:border-sky-400 transition-colors">
                    <div class="pl-3 pr-2 text-slate-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari berita, kegiatan warga, atau nomor surat edaran..."
                           class="w-full py-2 px-1 text-xs sm:text-sm text-white placeholder-slate-300 bg-transparent outline-none">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-[#0284C7] hover:bg-sky-500 text-white font-semibold text-xs transition-colors flex-shrink-0">
                        Cari Warta
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Clean Ice-Slate Editorial Canvas (#F4F8FD) --}}
    <div class="bg-[#F4F8FD] py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">

            {{-- Emoji-Free Civic Tabs & Category Filter Row --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-6 border-b border-slate-200/90">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="switchWartaTab('berita')" id="tab-berita-btn"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all bg-[#0284C7] text-white shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>Kabar &amp; Liputan</span>
                        <span class="px-1.5 py-0.5 rounded-md bg-white/20 text-[10px]">{{ $beritaList->total() }}</span>
                    </button>

                    <button type="button" onclick="switchWartaTab('pengumuman')" id="tab-pengumuman-btn"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all bg-white text-slate-600 border border-slate-200 hover:bg-slate-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span>Pengumuman Resmi</span>
                        <span class="px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px]">{{ $pengumumanList->count() }}</span>
                    </button>

                    <button type="button" onclick="switchWartaTab('agenda')" id="tab-agenda-btn"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-all bg-white text-slate-600 border border-slate-200 hover:bg-slate-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Agenda Wilayah</span>
                        <span class="px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px]">{{ $agendaList->count() }}</span>
                    </button>
                </div>

                @if($kategoriList->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <a href="{{ route('berita.index', request('q') ? ['q' => request('q')] : []) }}"
                           class="px-3 py-1.5 rounded-full font-medium transition-colors {{ !request('kategori') ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                            Semua Topik
                        </a>
                        @foreach($kategoriList as $kat)
                            <a href="{{ route('berita.index', array_filter(['kategori' => $kat, 'q' => request('q')])) }}"
                               class="px-3 py-1.5 rounded-full font-medium transition-colors {{ request('kategori') === $kat ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                                {{ $kat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- TAB 1: BERITA EDITORIAL (FEATURED LEAD SPLIT + 3-COL BORDERLESS GRID) --}}
            <div id="warta-berita-content" class="space-y-12">
                @if($beritaList->isNotEmpty())
                    @php
                        $featuredBerita = $beritaList->first();
                        $gridBerita = $beritaList->skip(1);
                    @endphp

                    {{-- Featured Lead Article Split Row --}}
                    <article id="berita-featured-lead" class="pb-10 border-b border-slate-200/80">
                        <a href="{{ route('berita.show', $featuredBerita->slug) }}" class="group grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            <div class="lg:col-span-6">
                                <div class="rounded-2xl overflow-hidden aspect-[16/10] bg-slate-200 shadow-sm">
                                    <img src="{{ $featuredBerita->foto ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80' }}"
                                         alt="{{ $featuredBerita->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                                </div>
                            </div>
                            <div class="lg:col-span-6 space-y-4">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-medium">
                                    <time datetime="{{ $featuredBerita->published_at?->toDateString() }}">
                                        {{ $featuredBerita->published_at?->translatedFormat('d M Y') ?? 'Terkini' }}
                                    </time>
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-[#0284C7] font-semibold">
                                        {{ $featuredBerita->kategori ?? 'Warta Wilayah' }}
                                    </span>
                                </div>

                                <h2 class="font-display font-bold text-2xl sm:text-3xl lg:text-[34px] text-slate-900 leading-tight group-hover:text-[#0284C7] transition-colors">
                                    {{ $featuredBerita->judul }}
                                </h2>

                                <p class="text-sm sm:text-base text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $featuredBerita->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($featuredBerita->konten), 190) }}
                                </p>

                                <div class="flex items-center gap-3 pt-2">
                                    <div class="w-9 h-9 rounded-full bg-[#0F172A] text-[#FFB703] flex items-center justify-center font-bold text-xs flex-shrink-0">
                                        KK
                                    </div>
                                    <div class="text-xs leading-tight">
                                        <p class="font-semibold text-slate-900">{{ $featuredBerita->penulis ?? 'Tim Redaksi Kelurahan' }}</p>
                                        <p class="text-slate-500">Humas &amp; Informasi Publik Konda</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>

                    {{-- 3-Column Borderless Editorial Article Grid --}}
                    <div id="berita-editorial-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-11">
                        @foreach($gridBerita as $b)
                            <article class="group flex flex-col">
                                <a href="{{ route('berita.show', $b->slug) }}" class="flex flex-col h-full">
                                    <div class="rounded-xl overflow-hidden aspect-[16/10] bg-slate-200 mb-4">
                                        <img src="{{ $b->foto ?: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=900&q=80' }}"
                                             alt="{{ $b->judul }}"
                                             class="w-full h-full object-cover group-hover:scale-[1.04] transition-transform duration-500">
                                    </div>

                                    <div class="flex items-center gap-2.5 text-[11px] font-medium text-slate-500 mb-2">
                                        <time datetime="{{ $b->published_at?->toDateString() }}">
                                            {{ $b->published_at?->translatedFormat('d M Y') ?? 'Baru' }}
                                        </time>
                                        <span class="px-2 py-0.5 rounded-full bg-sky-100 text-[#0284C7] font-semibold">
                                            {{ $b->kategori ?? 'Kabar Konda' }}
                                        </span>
                                    </div>

                                    <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 group-hover:text-[#0284C7] transition-colors leading-snug line-clamp-2 mb-2">
                                        {{ $b->judul }}
                                    </h3>

                                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-3 mb-4 flex-1">
                                        {{ $b->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($b->konten), 130) }}
                                    </p>

                                    <div class="flex items-center gap-2.5 pt-2">
                                        <div class="w-7 h-7 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                            RD
                                        </div>
                                        <div class="text-[11px] leading-tight">
                                            <p class="font-semibold text-slate-800">{{ $b->penulis ?? 'Redaksi Konda' }}</p>
                                            <p class="text-slate-400">Pemerintah Kelurahan</p>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    @if($beritaList->hasPages())
                        <div class="pt-6 border-t border-slate-200/80">
                            {{ $beritaList->links() }}
                        </div>
                    @endif
                @else
                    <div id="berita-featured-lead"></div>
                    <div id="berita-editorial-grid" class="py-16 px-6 bg-white rounded-2xl border border-slate-200 text-center space-y-3">
                        <p class="font-display font-bold text-lg text-slate-900">Tidak Ada Warta Ditemukan</p>
                        <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto">
                            Kata kunci atau topik yang Anda pilih belum tersedia. Coba cari istilah lain atau tampilkan seluruh warta.
                        </p>
                        @if(request('q') || request('kategori'))
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0284C7] text-white text-xs font-semibold hover:bg-sky-700 transition-colors">
                                Reset Pencarian
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- TAB 2: PENGUMUMAN RESMI --}}
            <div id="warta-pengumuman-content" class="hidden space-y-6">
                @if($pengumumanList->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($pengumumanList as $p)
                            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-sky-300 transition-colors flex gap-4">
                                <div class="w-1 rounded-full bg-[#0284C7] flex-shrink-0"></div>
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-500">
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 uppercase tracking-wider text-[10px]">Edaran Resmi</span>
                                        <span>{{ $p->published_at?->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 leading-snug">
                                        {{ $p->judul }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                        {{ $p->isi }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 bg-white rounded-2xl border border-slate-200 text-center text-sm text-slate-500">
                        Belum ada pengumuman resmi yang dipublikasikan.
                    </div>
                @endif
            </div>

            {{-- TAB 3: AGENDA WILAYAH --}}
            <div id="warta-agenda-content" class="hidden space-y-6">
                @if($agendaList->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($agendaList as $a)
                            <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-sky-300 transition-colors flex flex-col justify-between space-y-4">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-[#0284C7] font-semibold">
                                            {{ $a->kategori ?? 'Kegiatan Warga' }}
                                        </span>
                                        <span class="font-semibold text-slate-500">
                                            {{ $a->tanggal_mulai?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 leading-snug">
                                        {{ $a->judul }}
                                    </h3>
                                    @if($a->deskripsi)
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">
                                            {{ $a->deskripsi }}
                                        </p>
                                    @endif
                                </div>
                                <div class="pt-3 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-500">
                                    <svg class="w-4 h-4 text-[#0284C7] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate">{{ $a->lokasi ?? 'Kelurahan Konda' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 bg-white rounded-2xl border border-slate-200 text-center text-sm text-slate-500">
                        Belum ada jadwal agenda wilayah dalam waktu dekat.
                    </div>
                @endif
            </div>
        </div>
    </div>
    </div>

    @push('scripts')
    <script>
    function switchWartaTab(tab) {
        const tabs = ['berita', 'pengumuman', 'agenda'];
        tabs.forEach(t => {
            const btn = document.getElementById('tab-' + t + '-btn');
            const content = document.getElementById('warta-' + t + '-content');
            if (!btn || !content) return;
            if (t === tab) {
                btn.classList.add('bg-[#0284C7]', 'text-white', 'shadow-xs');
                btn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                content.classList.remove('hidden');
            } else {
                btn.classList.remove('bg-[#0284C7]', 'text-white', 'shadow-xs');
                btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
                content.classList.add('hidden');
            }
        });
    }
    </script>
    @endpush
</x-layouts.app>
