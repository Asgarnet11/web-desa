<x-filament-widgets::widget>
    <div class="rounded-2xl border border-sky-200/80 dark:border-slate-800 bg-gradient-to-r from-sky-50 via-white to-indigo-50/70 dark:from-slate-900 dark:via-slate-900 dark:to-slate-800 px-4 py-3 sm:px-5 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 min-w-0">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#0284C7]/12 text-[#0369A1] border border-[#0284C7]/25 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/30 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0284C7] dark:bg-sky-400 shrink-0"></span>
                <span>{{ $roleBadge }}</span>
            </span>
            <span class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                {{ $roleContext }}
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0 text-xs">
            @if ($user?->isOperator() || $user?->isPimpinan())
                @if ($pendingMutasi > 0)
                    <a
                        href="/admin/mutasi-penduduks"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100 dark:bg-amber-500/15 dark:text-amber-200 dark:border-amber-500/30 font-medium tabular-nums transition-colors"
                    >
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600 dark:bg-amber-400 shrink-0"></span>
                        <span>{{ $pendingMutasi }} mutasi LAMPID diajukan</span>
                    </a>
                @endif

                @if ($pendingPengaduan > 0)
                    <a
                        href="/admin/pengaduans"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-slate-800 border border-slate-200 hover:border-sky-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700 font-medium tabular-nums transition-colors"
                    >
                        <span>{{ $pendingPengaduan }} pengaduan perlu verifikasi</span>
                    </a>
                @endif

                @if ($pendingUmkm > 0)
                    <a
                        href="/admin/umkms"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-slate-800 border border-slate-200 hover:border-sky-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700 font-medium tabular-nums transition-colors"
                    >
                        <span>{{ $pendingUmkm }} UMKM menunggu kurasi</span>
                    </a>
                @endif
            @elseif ($user?->isKaderKesehatan())
                <a
                    href="/admin/pemantauan-kesehatans"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $bumilResti > 0 ? 'bg-amber-50 text-amber-900 border-amber-200 dark:bg-amber-500/15 dark:text-amber-200 dark:border-amber-500/30' : 'bg-sky-50 text-sky-900 border-sky-200 dark:bg-sky-500/15 dark:text-sky-200 dark:border-sky-500/30' }} border font-medium tabular-nums"
                >
                    <span>{{ $bumilResti > 0 ? "{$bumilResti} Ibu Hamil Resti/KEK diprioritaskan" : 'Seluruh Ibu Hamil terpantau normal' }}</span>
                </a>
            @elseif ($user?->isKetuaRtRw())
                <span class="text-[11px] text-slate-600 dark:text-slate-300 tabular-nums font-medium">
                    {{ $pendingMutasi }} pengajuan mutasi menunggu pengesahan loket
                </span>
            @elseif ($user?->isSuperAdmin() && $latestLog)
                <span class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                    Log terakhir: {{ $latestLog->entitas }} ({{ $latestLog->aksi }}) &middot; {{ $latestLog->created_at?->diffForHumans() }}
                </span>
            @else
                <span class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums">
                    Tanggal sistem: {{ now()->translatedFormat('d M Y') }}
                </span>
            @endif
        </div>
    </div>
</x-filament-widgets::widget>
