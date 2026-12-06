@props(['data'])

@php
    $statistik = $data['statistik'] ?? [];
    $demografi = $statistik['demografi'] ?? [];
    $rincian = $demografi['rincian'] ?? [];
    $lakiLaki = (int) ($demografi['laki_laki'] ?? 0);
    $perempuan = (int) ($demografi['perempuan'] ?? 0);
    $totalRaw = (int) ($demografi['total_penduduk'] ?? ($lakiLaki + $perempuan));
    $totalPop = max(1, $totalRaw);
    $pctLaki = round(($lakiLaki / $totalPop) * 100, 1);
    $pctPerempuan = round(($perempuan / $totalPop) * 100, 1);
    $usia = $rincian['usia'] ?? ['0-14' => 0, '15-39' => 0, '40-64' => 0, '65+' => 0];
    $pendidikan = $rincian['pendidikan'] ?? ['SD/Sederajat' => 0, 'SMP/Sederajat' => 0, 'SMA/SMK' => 0, 'Diploma/Sarjana' => 0];
@endphp

<section id="statistik" class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <h2 class="font-display font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
                    Data Kependudukan Wilayah
                </h2>
                <p class="text-base text-slate-700 leading-relaxed">
                    Rekapitulasi data penduduk induk Kelurahan Konda yang tercatat resmi pada basis data administrasi kependudukan.
                </p>
            </div>
            <a href="{{ route('satu-data.index') }}" class="text-base font-semibold text-[#1B4332] underline underline-offset-8 decoration-2 hover:text-[#0369A1] transition-colors self-start sm:self-auto whitespace-nowrap">
                Buka Portal Satu Data
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left 5 Columns: Figure-First Gender Summary & Age Distribution --}}
            <div class="lg:col-span-5 bg-[#F4F8FD] p-7 sm:p-8 space-y-6">
                <div class="flex items-baseline justify-between gap-4">
                    <h3 class="font-display font-bold text-xl text-slate-900">Komposisi Penduduk</h3>
                    <p class="font-display font-bold text-2xl text-[#1B4332] tabular-nums" data-count-target="{{ $totalRaw }}">
                        {{ number_format($totalRaw, 0, ',', '.') }} Jiwa
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-5 bg-white">
                        <p class="font-display font-bold text-3xl text-slate-900 tabular-nums" data-count-target="{{ $lakiLaki }}">
                            {{ number_format($lakiLaki, 0, ',', '.') }}
                        </p>
                        <p class="text-sm font-medium text-slate-700 mt-1">
                            Laki-laki ({{ $pctLaki }}%)
                        </p>
                    </div>

                    <div class="p-5 bg-white">
                        <p class="font-display font-bold text-3xl text-slate-900 tabular-nums" data-count-target="{{ $perempuan }}">
                            {{ number_format($perempuan, 0, ',', '.') }}
                        </p>
                        <p class="text-sm font-medium text-slate-700 mt-1">
                            Perempuan ({{ $pctPerempuan }}%)
                        </p>
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <h4 class="font-display font-bold text-base text-slate-900">Sebaran Kelompok Usia</h4>
                    <div class="space-y-3 text-sm">
                        @foreach($usia as $label => $jumlah)
                            <div>
                                <div class="flex justify-between font-medium text-slate-800 mb-1">
                                    <span>Usia {{ $label }} Tahun</span>
                                    <span class="tabular-nums font-semibold">{{ number_format($jumlah, 0, ',', '.') }} Jiwa</span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-200 overflow-hidden">
                                    <div class="h-full bg-[#1B4332]" style="width: {{ min(100, round(($jumlah / $totalPop) * 100 * 1.8)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right 7 Columns: Mobile-Safe Non-Overflowing Education Table --}}
            <div class="lg:col-span-7 bg-[#F4F8FD] p-7 sm:p-8 space-y-5">
                <div class="flex items-baseline justify-between gap-4">
                    <h3 class="font-display font-bold text-xl text-slate-900">Tingkat Pendidikan Warga</h3>
                    <span class="text-sm text-slate-700">{{ count($pendidikan) }} Kelompok</span>
                </div>

                <div class="bg-white">
                    <table class="w-full text-left border-collapse text-sm sm:text-base">
                        <thead>
                            <tr class="border-b border-slate-200 text-sm text-slate-600">
                                <th class="py-3.5 px-4 sm:px-5 font-semibold">Jenjang Pendidikan</th>
                                <th class="py-3.5 px-4 sm:px-5 font-semibold text-right">Jumlah</th>
                                <th class="py-3.5 px-4 sm:px-5 font-semibold text-right hidden sm:table-cell">Persentase</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-slate-800">
                            @foreach($pendidikan as $jenjang => $total)
                                @php $pctPendidikan = round(($total / $totalPop) * 100, 1); @endphp
                                <tr>
                                    <td class="py-3.5 px-4 sm:px-5 font-medium text-slate-900">{{ $jenjang }}</td>
                                    <td class="py-3.5 px-4 sm:px-5 text-right font-bold tabular-nums text-slate-900">
                                        {{ number_format($total, 0, ',', '.') }} Jiwa
                                        <span class="sm:hidden font-normal text-slate-600">({{ $pctPendidikan }}%)</span>
                                    </td>
                                    <td class="py-3.5 px-4 sm:px-5 text-right tabular-nums text-slate-700 hidden sm:table-cell">{{ $pctPendidikan }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
