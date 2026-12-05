@php
    $primaryFolders = array_slice($actions, 0, 4);
    $secondaryLinks = array_slice($actions, 4);

    $renderIcon = static function (string $icon): string {
        return match ($icon) {
            'map' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>',
            'globe' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>',
            'chat' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>',
            'users' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
            'wrench' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" /></svg>',
            'building' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>',
            'storefront' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h18l-2 9H5L3 3zm0 9v9a1 1 0 001 1h16a1 1 0 001-1v-9M9 21v-6a2 2 0 012-2h2a2 2 0 012 2v6" /></svg>',
            'map-pin' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
            'newspaper' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>',
            'document' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>',
            'shield' => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
            default => '<svg class="w-4 h-4 shrink-0" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>',
        };
    };
@endphp

<x-filament-widgets::widget>
    <div class="space-y-4">
        {{-- Section Title Row (Google Drive Quick Access Header Style) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#0284C7] text-white shadow-xs shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4 shrink-0" style="width: 18px; height: 18px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="font-display text-sm sm:text-base font-bold text-slate-900 dark:text-white tracking-tight">
                        {{ $heading }}
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ $subheading }}
                    </p>
                </div>
            </div>

            <span class="inline-flex items-center self-start sm:self-auto px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 shrink-0">
                Akses Cepat Peran
            </span>
        </div>

        {{-- Top 4 Google Drive-Style Folder Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ($primaryFolders as $idx => $action)
                @php
                    $isHeroCard = $idx === 0;
                @endphp
                <a
                    href="{{ $action['url'] }}"
                    @if (! empty($action['external'])) target="_blank" rel="noopener noreferrer" @endif
                    class="konda-folder-card group flex flex-col focus:outline-none"
                >
                    {{-- Folder Top-Left Tab Ear --}}
                    <div @class([
                        'w-24 h-2.5 rounded-t-xl transition-colors',
                        'bg-[#0284C7]' => $isHeroCard,
                        'bg-slate-200 group-hover:bg-sky-200 dark:bg-slate-800 dark:group-hover:bg-sky-900/70' => ! $isHeroCard,
                    ])></div>

                    {{-- Folder Card Body --}}
                    <div @class([
                        'flex-1 rounded-2xl rounded-tl-none p-4 sm:p-5 flex flex-col justify-between gap-5 transition-all duration-200',
                        'bg-gradient-to-br from-[#0284C7] via-[#0369A1] to-[#1E40AF] text-white shadow-lg shadow-sky-600/20 group-hover:-translate-y-0.5 group-hover:shadow-xl group-hover:shadow-sky-600/25' => $isHeroCard,
                        'bg-[#F8FAFC] hover:bg-sky-50/70 border border-slate-200/90 hover:border-sky-300 dark:bg-slate-900 dark:hover:bg-slate-800/90 dark:border-slate-800 dark:hover:border-sky-700 group-hover:-translate-y-0.5' => ! $isHeroCard,
                    ])>
                        <div class="flex items-center justify-between gap-2">
                            <span @class([
                                'inline-flex items-center justify-center w-10 h-10 rounded-xl shrink-0 transition-transform group-hover:scale-105',
                                'bg-white/20 text-white border border-white/20 backdrop-blur-xs' => $isHeroCard,
                                'bg-white text-[#0284C7] border border-slate-200 shadow-2xs dark:bg-slate-800 dark:text-sky-400 dark:border-slate-700' => ! $isHeroCard,
                            ])>
                                {!! $renderIcon($action['icon']) !!}
                            </span>

                            @if (! empty($action['badge']))
                                <span @class([
                                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold whitespace-nowrap tabular-nums',
                                    'bg-white/20 text-white border border-white/25' => $isHeroCard,
                                    'bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30' => ! $isHeroCard,
                                ])>
                                    {{ $action['badge'] }}
                                </span>
                            @else
                                <svg @class([
                                    'w-4 h-4 transition-transform group-hover:translate-x-0.5 shrink-0',
                                    'text-sky-100' => $isHeroCard,
                                    'text-slate-400 group-hover:text-[#0284C7] dark:text-slate-500 dark:group-hover:text-sky-400' => ! $isHeroCard,
                                ]) style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    @if (! empty($action['external']))
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10" />
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    @endif
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 space-y-1">
                            <span @class([
                                'block text-[10px] font-bold uppercase tracking-wider',
                                'text-sky-100/90' => $isHeroCard,
                                'text-slate-400 dark:text-slate-500' => ! $isHeroCard,
                            ])>
                                {{ $isHeroCard ? 'Prioritas Utama' : 'Modul Kerja' }}
                            </span>
                            <div @class([
                                'font-display font-bold text-[15px] leading-snug',
                                'text-white' => $isHeroCard,
                                'text-[#0369A1] dark:text-sky-300 group-hover:text-[#0284C7]' => ! $isHeroCard,
                            ])>
                                {{ $action['label'] }}
                            </div>
                            <div @class([
                                'text-xs leading-relaxed line-clamp-2',
                                'text-sky-100/90' => $isHeroCard,
                                'text-slate-500 dark:text-slate-400' => ! $isHeroCard,
                            ])>
                                {{ $action['sub'] }}
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Remaining Secondary Role Shortcuts --}}
        @if (count($secondaryLinks) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                @foreach ($secondaryLinks as $action)
                    <a
                        href="{{ $action['url'] }}"
                        @if (! empty($action['external'])) target="_blank" rel="noopener noreferrer" @endif
                        class="group rounded-xl border border-slate-200/90 bg-white hover:bg-sky-50/60 hover:border-sky-300 dark:bg-slate-900 dark:border-slate-800 dark:hover:bg-slate-800/80 dark:hover:border-sky-700 px-4 py-3 flex items-center justify-between gap-3 transition-colors"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-xl bg-sky-50 text-[#0284C7] border border-sky-100 dark:bg-sky-500/15 dark:text-sky-400 dark:border-sky-500/25 flex items-center justify-center shrink-0">
                                {!! $renderIcon($action['icon']) !!}
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-white group-hover:text-[#0284C7] dark:group-hover:text-sky-400 truncate">
                                    {{ $action['label'] }}
                                </div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                    {{ $action['sub'] }}
                                </div>
                            </div>
                        </div>

                        <svg class="w-4 h-4 text-slate-400 group-hover:text-[#0284C7] dark:text-slate-500 dark:group-hover:text-sky-400 shrink-0 transition-colors" style="width: 15px; height: 15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            @if (! empty($action['external']))
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            @endif
                        </svg>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
