<x-filament-panels::page.simple :heading="''" :subheading="''">
    @php
        $demoAccounts = [
            [
                'role' => 'Pimpinan (Lurah)',
                'email' => 'lurah@kelurahan.test',
                'scope' => 'Disposisi & KPI',
            ],
            [
                'role' => 'Operator Loket',
                'email' => 'operator@kelurahan.test',
                'scope' => 'Adminduk & Aduan',
            ],
            [
                'role' => 'Ketua RT 01 / RW 01',
                'email' => 'rt01@kelurahan.test',
                'scope' => 'Mutasi LAMPID',
            ],
            [
                'role' => 'Kader Kesehatan',
                'email' => 'kader@kelurahan.test',
                'scope' => 'Bumil & Balita',
            ],
            [
                'role' => 'Admin Wilayah',
                'email' => 'admin@kelurahan.test',
                'scope' => 'Supervisi Kec.',
            ],
            [
                'role' => 'Super Admin',
                'email' => 'superadmin@kelurahan.test',
                'scope' => 'Hak Akses & Audit',
            ],
        ];
    @endphp

    <div class="konda-login-card grid grid-cols-1 md:grid-cols-12 bg-white dark:bg-zinc-950 w-full">
        {{-- Mobile Top Accent Header Wave (< md only) --}}
        <div class="md:hidden relative overflow-hidden bg-gradient-to-r from-[#0284C7] via-[#0369A1] to-[#1E3A8A] px-6 py-5 text-white">
            <svg class="absolute -bottom-1 left-0 w-full h-5 text-white dark:text-zinc-950" preserveAspectRatio="none" viewBox="0 0 400 24" fill="currentColor" aria-hidden="true">
                <path d="M0,18 C110,4 260,26 400,8 L400,24 L0,24 Z" />
            </svg>
            <div class="relative z-10 flex items-center gap-3 pb-2">
                <span class="inline-flex items-center justify-center rounded-xl bg-white/15 border border-white/25 text-white shrink-0 w-9 h-9">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <path d="M12 8v8" />
                        <path d="M8.5 11.5 12 8l3.5 3.5" />
                    </svg>
                </span>
                <div>
                    <div class="font-display font-bold text-sm leading-tight">Kelurahan Konda</div>
                    <div class="text-[11px] text-sky-100">Kec. Konda · Kab. Konawe Selatan</div>
                </div>
            </div>
        </div>

        {{-- Left Column: Form + Demo Accounts --}}
        <div class="md:col-span-7 px-6 py-7 sm:px-10 sm:py-9 lg:px-12 lg:py-10 flex flex-col justify-between gap-6">
            <div class="space-y-6">
                {{-- Brand Lockup (Desktop / Tablet) --}}
                <div class="hidden md:flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center rounded-xl bg-gradient-to-br from-[#0284C7] to-[#1E40AF] text-white shadow-sm shrink-0 w-9 h-9">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="M12 8v8" />
                            <path d="M8.5 11.5 12 8l3.5 3.5" />
                        </svg>
                    </span>
                    <div class="flex flex-col leading-none">
                        <span class="font-display font-bold text-base tracking-tight text-slate-900 dark:text-white">
                            KELURAHAN KONDA
                        </span>
                        <span class="text-[11px] font-medium text-sky-700 dark:text-sky-400 mt-0.5">
                            Kec. Konda · Kab. Konawe Selatan
                        </span>
                    </div>
                </div>

                {{-- Title & Subtitle --}}
                <div class="space-y-1">
                    <h1 class="font-display text-2xl sm:text-[1.65rem] font-bold tracking-tight text-slate-900 dark:text-white">
                        {{ $this->getHeading() }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 leading-relaxed">
                        {{ $this->getSubheading() }}
                    </p>
                </div>

                {{-- Filament Underline Login Form --}}
                <div class="konda-login-form-wrap">
                    {{ $this->content }}
                </div>
            </div>

            {{-- Compact 6-Role Demo Quick Selector --}}
            <div class="space-y-4">
                <div class="pt-4 border-t border-slate-100 dark:border-zinc-800">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-zinc-500">
                            Akses Cepat Akun Pengujian Peran
                        </span>
                        @if ($selectedDemoEmail)
                            <span class="text-[11px] font-semibold text-[#0284C7] dark:text-sky-400">
                                Terisi: {{ $selectedDemoEmail }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach ($demoAccounts as $account)
                            @php
                                $isSelected = $selectedDemoEmail === $account['email'];
                            @endphp
                            <button
                                type="button"
                                wire:click="selectRole('{{ $account['email'] }}')"
                                @class([
                                    'group text-left rounded-xl border px-2.5 py-2 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#0284C7]/30',
                                    'border-[#0284C7] bg-sky-50/80 dark:border-sky-500 dark:bg-sky-950/40 shadow-xs' => $isSelected,
                                    'border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-sky-300 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:border-sky-700' => ! $isSelected,
                                ])
                            >
                                <div class="flex items-center justify-between gap-1.5">
                                    <span class="text-[11px] font-semibold text-slate-800 dark:text-zinc-100 truncate">
                                        {{ $account['role'] }}
                                    </span>
                                    <span @class([
                                        'h-1.5 w-1.5 rounded-full shrink-0',
                                        'bg-[#0284C7] dark:bg-sky-400' => $isSelected,
                                        'bg-slate-300 dark:bg-zinc-700 group-hover:bg-sky-400' => ! $isSelected,
                                    ])></span>
                                </div>
                                <span class="block text-[10px] font-mono text-slate-500 dark:text-zinc-400 truncate mt-0.5 tabular-nums">
                                    {{ $account['email'] }}
                                </span>
                                <span class="block text-[10px] text-slate-400 dark:text-zinc-500 truncate">
                                    {{ $account['scope'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Footer Bar --}}
                <div class="pt-3 border-t border-slate-100 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500 dark:text-zinc-400">
                    <a
                        href="/"
                        class="inline-flex items-center gap-1.5 font-semibold text-slate-700 hover:text-[#0284C7] dark:text-zinc-300 dark:hover:text-sky-400 transition-colors"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Portal Publik</span>
                    </a>

                    <a href="/regulasi" class="inline-flex items-center gap-1.5 text-[11px] text-slate-500 hover:text-[#0284C7] dark:text-zinc-400 dark:hover:text-sky-400 transition-colors">
                        <svg class="w-3.5 h-3.5 shrink-0 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>Kepatuhan UU PDP &amp; Audit Aktif</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Column: Organic Blue-Indigo Wave + Isometric Civic Portal Visual --}}
        <div class="konda-login-visual hidden md:flex md:col-span-5 relative overflow-hidden bg-white dark:bg-zinc-900 items-center justify-center p-6 lg:p-8 select-none">
            {{-- Organic Curving Liquid Wave SVG Backdrop (Matches Member Area Split Style) --}}
            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 420 560" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="kondaBlobGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#0284C7" />
                        <stop offset="52%" stop-color="#1D4ED8" />
                        <stop offset="100%" stop-color="#1E1B4B" />
                    </linearGradient>
                    <linearGradient id="kondaBlobSoft" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.35" />
                        <stop offset="100%" stop-color="#312E81" stop-opacity="0.18" />
                    </linearGradient>
                </defs>
                <path d="M98,42 C170,-12 315,12 420,46 L420,560 L34,560 C16,492 58,415 36,335 C14,256 -6,178 48,108 C64,86 76,58 98,42 Z" fill="url(#kondaBlobSoft)" />
                <path d="M128,62 C205,12 332,32 420,66 L420,560 L58,560 C38,494 74,424 54,344 C34,264 14,190 70,124 C86,104 102,80 128,62 Z" fill="url(#kondaBlobGrad)" />
                <circle cx="48" cy="395" r="14" fill="#0EA5E9" opacity="0.5" />
                <circle cx="382" cy="48" r="22" fill="#38BDF8" opacity="0.22" />
            </svg>

            {{-- Centered Hologram Isometric Vector Illustration --}}
            <div class="relative z-10 flex flex-col items-center text-center max-w-[260px] space-y-5 mt-6">
                <svg class="w-56 h-52 drop-shadow-2xl" viewBox="0 0 260 240" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <linearGradient id="holoPad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.95" />
                            <stop offset="100%" stop-color="#1D4ED8" stop-opacity="0.95" />
                        </linearGradient>
                        <linearGradient id="screenGlass" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#BAE6FD" stop-opacity="0.45" />
                            <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0.12" />
                        </linearGradient>
                    </defs>

                    {{-- Isometric Base Platform --}}
                    <ellipse cx="140" cy="196" rx="76" ry="22" fill="#0F172A" opacity="0.32" />
                    <ellipse cx="140" cy="188" rx="68" ry="18" fill="url(#holoPad)" stroke="#7DD3FC" stroke-width="1.5" />
                    <ellipse cx="140" cy="186" rx="46" ry="11" fill="#E0F2FE" opacity="0.9" />

                    {{-- Curved Hologram Panels --}}
                    <path d="M62 72 Q140 42 218 72 L212 142 Q140 116 68 142 Z" fill="url(#screenGlass)" stroke="#7DD3FC" stroke-width="1.5" />
                    <path d="M74 86 Q105 76 132 82 L130 124 Q102 118 76 128 Z" fill="#0F172A" fill-opacity="0.28" stroke="#BAE6FD" stroke-width="1" />
                    <path d="M144 82 Q178 76 206 86 L202 126 Q174 118 144 124 Z" fill="#0F172A" fill-opacity="0.28" stroke="#BAE6FD" stroke-width="1" />

                    {{-- Bar Chart Inside Hologram --}}
                    <rect x="152" y="106" width="8" height="14" rx="2" fill="#38BDF8" />
                    <rect x="164" y="98" width="8" height="22" rx="2" fill="#7DD3FC" />
                    <rect x="176" y="92" width="8" height="28" rx="2" fill="#E0F2FE" />
                    <rect x="188" y="88" width="8" height="32" rx="2" fill="#34D399" />

                    {{-- Population / Map Lines Inside Left Holo --}}
                    <line x1="84" y1="94" x2="120" y2="90" stroke="#E0F2FE" stroke-width="3" stroke-linecap="round" />
                    <line x1="84" y1="104" x2="112" y2="101" stroke="#7DD3FC" stroke-width="2.5" stroke-linecap="round" />
                    <line x1="84" y1="114" x2="118" y2="110" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round" />

                    {{-- Central Floating Civic Core & Shield --}}
                    <rect x="120" y="128" width="40" height="44" rx="14" fill="#FFFFFF" stroke="#BAE6FD" stroke-width="2" />
                    <circle cx="140" cy="144" r="10" fill="#0284C7" />
                    <path d="M140 137 L145 139.5 V144 C145 147.2 142.8 149.7 140 151 C137.2 149.7 135 147.2 135 144 V139.5 Z" fill="#FFFFFF" />
                    <rect x="128" y="159" width="24" height="4" rx="2" fill="#93C5FD" />

                    {{-- Glowing Floating Orbit Dots --}}
                    <circle cx="52" cy="108" r="4" fill="#7DD3FC" />
                    <circle cx="228" cy="104" r="3.5" fill="#34D399" />
                    <circle cx="140" cy="40" r="3.5" fill="#E0F2FE" />
                </svg>

                <div class="space-y-1.5 text-white pl-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-semibold tracking-wide backdrop-blur-xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        <span>Satu Data &amp; Adminduk Konda</span>
                    </span>
                    <p class="text-xs text-sky-100/90 leading-relaxed">
                        Kendali layanan surat, mutasi penduduk realtime, Posyandu &amp; peta spasial terenkripsi UU PDP.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page.simple>
