@props(['data'])

@php
    $layananList = $data['layanan'] ?? collect();
@endphp

<section id="layanan" class="py-16 lg:py-24 bg-[#F4F8FD]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
                    Layanan Publik Tanpa Biaya
                </h2>
                <p class="text-base text-slate-700 leading-relaxed">
                    Seluruh permohonan surat keterangan dan rekomendasi di Kelurahan Konda diproses cepat, terbuka, dan tanpa pungutan biaya.
                </p>
            </div>

            <a href="{{ route('layanan.index') }}" class="text-base font-semibold text-[#1B4332] underline underline-offset-8 decoration-2 hover:text-[#0284C7] transition-colors self-start md:self-auto whitespace-nowrap">
                Semua Daftar Layanan
            </a>
        </div>

        {{-- Banded Editorial Service List (Replaces Repeated 4-Card Icon Grid) --}}
        <div class="space-y-2">
            @foreach($layananList->take(5) as $idx => $lay)
                <div class="{{ $idx % 2 === 0 ? 'bg-white' : 'bg-slate-200/60' }} p-6 sm:px-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <h3 class="font-display font-bold text-lg sm:text-xl text-slate-900">
                            {{ $lay->nama_layanan }}
                        </h3>
                        <p class="text-sm text-slate-700">
                            Waktu penyelesaian: <strong class="font-semibold text-slate-900">{{ $lay->waktu_penyelesaian }}</strong>
                            &middot; Biaya: <strong class="font-semibold text-[#1B4332]">{{ $lay->biaya }}</strong>
                        </p>
                    </div>

                    <a href="{{ route('layanan.index') }}" class="text-sm sm:text-base font-semibold text-[#0369A1] underline underline-offset-4 hover:text-slate-900 transition-colors whitespace-nowrap self-start md:self-center">
                        Lihat Persyaratan &amp; Alur
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
