<x-layouts.app :title="'Satu Data & Transparansi Publik - Kelurahan Konda'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-12">
        <!-- Page Header -->
        <div class="space-y-2">
            <div class="flex items-center gap-2 text-xs font-bold text-[#FFB703] uppercase tracking-wider">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>PORTAL SATU DATA & KETERBUKAAN INFORMASI PUBLIK (KIP)</span>
            </div>
            <h1 class="font-serif font-black text-3xl sm:text-4xl text-[#1B4332] tracking-tight">
                Statistik Kewilayahan & Ekosistem Data Terbuka
            </h1>
            <p class="text-xs sm:text-sm text-gray-600 max-w-3xl leading-relaxed">
                Akses terbuka data agregat kependudukan, capaian pembangunan, sebaran infrastruktur publik, dan direktori ekonomi Kelurahan Konda. Terbuka bagi masyarakat, perencana daerah, dan akademisi.
            </p>
            <div class="pt-1 flex flex-wrap items-center gap-2 text-[11px] text-gray-600">
                <span class="font-semibold text-[#1B4332]">Acuan Regulasi:</span>
                <span>UU No. 24/2013</span>
                <span>&middot;</span>
                <span>Permendagri No. 47/2016</span>
                <span>&middot;</span>
                <span>Perpres No. 39/2019 (Satu Data)</span>
                <span>&middot;</span>
                <span>Permendagri No. 13/2024</span>
                <span>&middot;</span>
                <span>UU No. 27/2022 (UU PDP — agregat anonim tanpa data pribadi)</span>
                <a href="{{ route('regulasi.index') }}" class="font-bold text-[#1B4332] underline hover:text-[#2D6A4F] ml-1">Rincian Tata Kelola Data &rarr;</a>
            </div>
        </div>

        @php
            $demografiData = $statistik['demografi'] ?? [];
            $totalPendudukReal = (int) ($demografiData['total_penduduk'] ?? 0);
            $totalKkReal = (int) ($demografiData['total_kk'] ?? 0);
            $rwCountReal = (int) ($statistik['wilayah']['rw_count'] ?? 0);
            $luasWilayah = (float) ($wilayah?->luas ?? 14.11);
            $kepadatanReal = $luasWilayah > 0 ? round($totalPendudukReal / $luasWilayah, 0) : 0;
            $rincianData = $demografiData['rincian'] ?? [];
            $mutasiReal = $rincianData['mutasi_tahun_ini'] ?? [];
            $kesehatanReal = $rincianData['kesehatan_keluarga'] ?? [];
        @endphp

        <!-- Section 1: Key Metric Highlight Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <!-- Penduduk -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-xs space-y-2">
                <div class="flex items-center justify-between text-gray-400">
                    <span class="text-[10px] font-bold uppercase tracking-wider">Total Penduduk</span>
                </div>
                <h3 class="font-serif font-black text-2xl sm:text-3xl text-[#1B4332] tabular-nums">
                    {{ number_format($totalPendudukReal, 0, ',', '.') }}
                </h3>
                <span class="text-[11px] text-gray-500 block tabular-nums">
                    {{ number_format($totalKkReal, 0, ',', '.') }} Kepala Keluarga
                </span>
            </div>

            <!-- Wilayah & RW -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-xs space-y-2">
                <div class="flex items-center justify-between text-gray-400">
                    <span class="text-[10px] font-bold uppercase tracking-wider">Luas Wilayah</span>
                </div>
                <h3 class="font-serif font-black text-2xl sm:text-3xl text-[#1B4332] tabular-nums">
                    {{ $wilayah?->luas ?? '14.11' }} <span class="text-base font-bold text-gray-500">km²</span>
                </h3>
                <span class="text-[11px] text-gray-500 block tabular-nums">
                    {{ $rwCountReal }} Rukun Warga (RW)
                </span>
            </div>

            <!-- Fasilitas Publik -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-xs space-y-2">
                <div class="flex items-center justify-between text-gray-400">
                    <span class="text-[10px] font-bold uppercase tracking-wider">Sarana Publik</span>
                </div>
                <h3 class="font-serif font-black text-2xl sm:text-3xl text-[#0284C7] tabular-nums">
                    {{ $statistik['fasilitas']['total'] ?? 0 }} <span class="text-base font-bold text-gray-500">Titik</span>
                </h3>
                <span class="text-[11px] text-emerald-700 font-bold block tabular-nums">
                    {{ $statistik['infrastruktur']['persentase_baik'] ?? 100 }}% Kondisi Baik
                </span>
            </div>

            <!-- Pengaduan Selesai -->
            <div class="bg-white rounded-3xl p-6 border border-gray-200/90 shadow-xs space-y-2">
                <div class="flex items-center justify-between text-gray-400">
                    <span class="text-[10px] font-bold uppercase tracking-wider">Respon Aduan Warga</span>
                </div>
                <h3 class="font-serif font-black text-2xl sm:text-3xl text-emerald-700 tabular-nums">
                    {{ $rasioSelesai }}%
                </h3>
                <span class="text-[11px] text-gray-500 block tabular-nums">
                    {{ $pengaduanSelesai }} dari {{ $totalPengaduan }} Tiket Selesai
                </span>
            </div>
        </div>

        <!-- Section 2: Interactive 3D Demographic & Facilities Breakdown Grid -->
        @php
            $lk = (int) ($demografiData['laki_laki'] ?? 0);
            $pr = (int) ($demografiData['perempuan'] ?? 0);
            $usiaData = $rincianData['usia'] ?? [];
            $pendidikanData = $rincianData['pendidikan'] ?? [];
            $pekerjaanData = $rincianData['pekerjaan'] ?? [];

            $shortLabelMap = [
                'Pemerintahan' => 'Pemda',
                'Kesehatan' => 'Kesehatan',
                'Pendidikan' => 'Sekolah',
                'Tempat Ibadah' => 'Ibadah',
                'Ekonomi & Pasar' => 'Pasar',
                'Infrastruktur & Utilitas' => 'Infra',
                'Sosial & Olahraga' => 'Sosial',
            ];
            $categoryColors = [
                'Pemerintahan' => '#1B4332',
                'Kesehatan' => '#B91C1C',
                'Pendidikan' => '#0369A1',
                'Tempat Ibadah' => '#2D6A4F',
                'Ekonomi & Pasar' => '#D97706',
                'Infrastruktur & Utilitas' => '#78350F',
                'Sosial & Olahraga' => '#059669',
            ];

            $fasilitas3DItems = collect($statistik['fasilitas']['per_kategori'] ?? [])
                ->map(fn ($count, $nama) => [
                    'label' => $nama,
                    'shortLabel' => $shortLabelMap[$nama] ?? \Illuminate\Support\Str::limit($nama, 10, ''),
                    'value' => (int) $count,
                    'color' => $categoryColors[$nama] ?? '#1B4332',
                ])
                ->values()
                ->push([
                    'label' => 'UMKM Warga',
                    'shortLabel' => 'UMKM',
                    'value' => (int) $totalUmkm,
                    'color' => '#EA580C',
                ])
                ->all();

            $satuData3DPayload = [
                'demografi' => [
                    'gender' => [
                        'title' => 'Komposisi Berdasarkan Jenis Kelamin',
                        'items' => [
                            ['label' => 'Laki-laki', 'shortLabel' => 'Laki-laki', 'value' => $lk, 'color' => '#0284C7'],
                            ['label' => 'Perempuan', 'shortLabel' => 'Perempuan', 'value' => $pr, 'color' => '#E11D48'],
                        ],
                    ],
                    'usia' => [
                        'title' => 'Distribusi Kelompok Usia Warga',
                        'items' => [
                            ['label' => '0–14 Tahun', 'shortLabel' => '0–14', 'value' => (int) ($usiaData['0-14'] ?? 0), 'color' => '#0369A1'],
                            ['label' => '15–39 Tahun', 'shortLabel' => '15–39', 'value' => (int) ($usiaData['15-39'] ?? 0), 'color' => '#059669'],
                            ['label' => '40–64 Tahun', 'shortLabel' => '40–64', 'value' => (int) ($usiaData['40-64'] ?? 0), 'color' => '#1B4332'],
                            ['label' => '65+ Tahun', 'shortLabel' => '65+', 'value' => (int) ($usiaData['65+'] ?? 0), 'color' => '#D97706'],
                        ],
                    ],
                    'pendidikan' => [
                        'title' => 'Tingkat Pendidikan Warga',
                        'items' => [
                            ['label' => 'SD/Sederajat', 'shortLabel' => 'SD', 'value' => (int) ($pendidikanData['SD/Sederajat'] ?? 0), 'color' => '#0369A1'],
                            ['label' => 'SMP/Sederajat', 'shortLabel' => 'SMP', 'value' => (int) ($pendidikanData['SMP/Sederajat'] ?? 0), 'color' => '#2D6A4F'],
                            ['label' => 'SMA/SMK', 'shortLabel' => 'SMA/SMK', 'value' => (int) ($pendidikanData['SMA/SMK'] ?? 0), 'color' => '#1B4332'],
                            ['label' => 'Diploma/Sarjana', 'shortLabel' => 'Diploma/S1', 'value' => (int) ($pendidikanData['Diploma/Sarjana'] ?? 0), 'color' => '#D97706'],
                        ],
                    ],
                    'pekerjaan' => [
                        'title' => 'Mata Pencaharian & Pekerjaan Warga',
                        'items' => [
                            ['label' => 'Karyawan Swasta', 'shortLabel' => 'Karyawan', 'value' => (int) ($pekerjaanData['Karyawan Swasta'] ?? 0), 'color' => '#0369A1'],
                            ['label' => 'Wirausaha/UMKM', 'shortLabel' => 'UMKM', 'value' => (int) ($pekerjaanData['Wirausaha/UMKM'] ?? 0), 'color' => '#EA580C'],
                            ['label' => 'Jasa/Profesional', 'shortLabel' => 'Jasa', 'value' => (int) ($pekerjaanData['Jasa/Profesional'] ?? 0), 'color' => '#059669'],
                            ['label' => 'PNS/TNI/Polri', 'shortLabel' => 'ASN/TNI', 'value' => (int) ($pekerjaanData['PNS/TNI/Polri'] ?? 0), 'color' => '#1B4332'],
                            ['label' => 'Lainnya/Pelajar', 'shortLabel' => 'Pelajar/Lain', 'value' => (int) ($pekerjaanData['Lainnya/Pelajar'] ?? 0), 'color' => '#64748B'],
                        ],
                    ],
                ],
                'fasilitas' => $fasilitas3DItems,
            ];
        @endphp

        <script type="application/json" id="satu-data-3d-payload">{!! json_encode($satuData3DPayload, JSON_UNESCAPED_UNICODE) !!}</script>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- Left: Grafik 3D Kependudukan + Dinamika LAMPID -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/90 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <h2 class="font-serif font-bold text-lg text-[#1B4332]">
                            Komposisi Penduduk 3D Interaktif
                        </h2>
                        <p id="demografi-dim-subtitle" class="text-xs text-slate-500 mt-0.5">
                            Komposisi Berdasarkan Jenis Kelamin &bull; Tahun {{ now()->year }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <button type="button"
                                id="demografi-reset-3d-btn"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                            Reset Sudut
                        </button>
                        <button type="button"
                                id="demografi-view-toggle-btn"
                                aria-pressed="false"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-[#1B4332] text-xs font-semibold text-[#1B4332] hover:bg-emerald-50 transition-colors cursor-pointer">
                            Lihat Tabel
                        </button>
                    </div>
                </div>

                <!-- Dimension Tabs -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" data-demografi-dim="gender" class="demografi-dim-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#1B4332] text-white transition-colors cursor-pointer">
                        Jenis Kelamin
                    </button>
                    <button type="button" data-demografi-dim="usia" class="demografi-dim-btn px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors cursor-pointer">
                        Kelompok Usia
                    </button>
                    <button type="button" data-demografi-dim="pendidikan" class="demografi-dim-btn px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors cursor-pointer">
                        Pendidikan
                    </button>
                    <button type="button" data-demografi-dim="pekerjaan" class="demografi-dim-btn px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors cursor-pointer">
                        Pekerjaan
                    </button>
                </div>

                <!-- 3D Interactive Canvas -->
                <div id="demografi-3d-wrap" class="relative rounded-2xl bg-slate-50/80 border border-slate-200/80 overflow-hidden">
                    <div id="demografi-chart-3d" class="w-full h-[320px] sm:h-[340px]"></div>
                    <p class="px-4 py-2 text-[11px] text-slate-500 border-t border-slate-200/70 bg-white/80 flex items-center justify-between gap-2">
                        <span>Geser grafik untuk memutar 360&deg; atau gulir untuk zoom</span>
                        <span class="font-semibold text-[#1B4332] tabular-nums">Total: {{ number_format($totalPendudukReal, 0, ',', '.') }} Jiwa</span>
                    </p>
                </div>

                <!-- Accessible Tabular View / Fallback -->
                <div id="demografi-table-panel" class="hidden rounded-2xl border border-slate-200 bg-white p-4">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-500 uppercase tracking-wider text-[11px]">
                                <th class="pb-2 font-semibold">Kategori</th>
                                <th class="pb-2 font-semibold text-right">Jumlah</th>
                                <th class="pb-2 font-semibold text-right">Proporsi</th>
                            </tr>
                        </thead>
                        <tbody id="demografi-table-body"></tbody>
                    </table>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/70 text-xs text-gray-700 leading-relaxed space-y-2">
                    <strong class="text-[#1B4332] block">Kepadatan &amp; Dinamika Kependudukan (LAMPID Real-Time):</strong>
                    <p>Kepadatan tercatat sebesar <strong>{{ number_format($kepadatanReal, 0, ',', '.') }} Jiwa/km²</strong> tersebar di {{ $rwCountReal }} Rukun Warga (RW).</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 border-t border-amber-200/60 text-[11px] tabular-nums">
                        <div>Lahir: <strong>{{ $mutasiReal['kelahiran'] ?? 0 }}</strong></div>
                        <div>Datang: <strong>{{ $mutasiReal['datang'] ?? 0 }}</strong></div>
                        <div>Pindah: <strong>{{ $mutasiReal['pindah_keluar'] ?? 0 }}</strong></div>
                        <div>Wafat: <strong>{{ $mutasiReal['kematian'] ?? 0 }}</strong></div>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 pt-2 border-t border-amber-200/60 text-[11px] text-emerald-900 tabular-nums">
                        <span>Ibu Hamil: <strong>{{ $kesehatanReal['ibu_hamil'] ?? 0 }}</strong></span>
                        <span>Balita Posyandu: <strong>{{ $kesehatanReal['balita_gizi'] ?? 0 }}</strong></span>
                        <span>Lansia Terdata: <strong>{{ $kesehatanReal['lansia_rentan'] ?? 0 }}</strong></span>
                    </div>
                </div>
            </div>

            <!-- Right: Grafik 3D Sebaran Sarana Publik & UMKM -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/90 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <h2 class="font-serif font-bold text-lg text-[#1B4332]">
                            Sebaran Sarana Publik &amp; UMKM 3D
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Total {{ $statistik['fasilitas']['total'] ?? 0 }} titik sarana &amp; {{ $totalUmkm }} UMKM terdata
                        </p>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto">
                        <button type="button"
                                id="fasilitas-reset-3d-btn"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors cursor-pointer">
                            Reset Sudut
                        </button>
                        <button type="button"
                                id="fasilitas-view-toggle-btn"
                                aria-pressed="false"
                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-[#1B4332] text-xs font-semibold text-[#1B4332] hover:bg-emerald-50 transition-colors cursor-pointer">
                            Lihat Tabel
                        </button>
                    </div>
                </div>

                <!-- 3D Interactive Canvas -->
                <div id="fasilitas-3d-wrap" class="relative rounded-2xl bg-slate-50/80 border border-slate-200/80 overflow-hidden">
                    <div id="fasilitas-chart-3d" class="w-full h-[380px] sm:h-[404px]"></div>
                    <p class="px-4 py-2 text-[11px] text-slate-500 border-t border-slate-200/70 bg-white/80 flex items-center justify-between gap-2">
                        <span>Arahkan kursor pada batang 3D untuk rincian unit</span>
                        <a href="{{ route('peta.index') }}" class="font-bold text-[#0369A1] hover:underline whitespace-nowrap">
                            Buka di Peta &rarr;
                        </a>
                    </p>
                </div>

                <!-- Accessible Tabular View / Fallback -->
                <div id="fasilitas-table-panel" class="hidden space-y-2.5">
                    @forelse($statistik['fasilitas']['per_kategori'] ?? [] as $kategoriNama => $count)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $categoryColors[$kategoriNama] ?? '#1B4332' }}"></span>
                                <span class="font-semibold text-slate-800">{{ $kategoriNama }}</span>
                            </div>
                            <span class="font-semibold px-2.5 py-0.5 rounded-lg bg-white text-[#1B4332] border border-slate-200 tabular-nums">
                                {{ $count }} Unit
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-gray-400">
                            Data sebaran fasilitas publik sedang diperbarui.
                        </div>
                    @endforelse

                    <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50 border border-orange-200/70 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-orange-600"></span>
                            <span class="font-semibold text-orange-900">UMKM &amp; Sentra Usaha Binaan</span>
                        </div>
                        <span class="font-semibold px-2.5 py-0.5 rounded-lg bg-white text-orange-800 border border-orange-200 tabular-nums">
                            {{ $totalUmkm }} Usaha
                        </span>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-700 leading-relaxed space-y-2">
                    <strong class="text-[#1B4332] block">Ringkasan Kesiapan Infrastruktur &amp; Layanan Spasial:</strong>
                    <p>Seluruh <strong>{{ $statistik['fasilitas']['total'] ?? 0 }} sarana publik</strong> terverifikasi dan <strong>{{ $totalUmkm }} sentra UMKM</strong> telah terpetakan dalam sistem SIG wilayah.</p>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5 pt-2 border-t border-slate-200 text-[11px] tabular-nums">
                        <span>Kategori Aktif: <strong>{{ count($statistik['fasilitas']['per_kategori'] ?? []) }} Sektor</strong></span>
                        <span>Kondisi Baik: <strong class="text-emerald-700">{{ $statistik['infrastruktur']['persentase_baik'] ?? 100 }}%</strong></span>
                        <span>Data Spasial: <strong>Terbuka (GeoJSON)</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Open Data Catalog (Download Center) -->
        @php
            $openDataDatasets = [
                [
                    'icon' => 'map',
                    'format' => 'GeoJSON',
                    'title' => 'Batas Poligon Kelurahan',
                    'description' => 'Geometri poligon batas administratif resmi Kelurahan Konda (GeoJSON).',
                    'route' => route('api.geojson.batas'),
                    'external' => true,
                    'buttonLabel' => 'Unduh .GeoJSON',
                    'iconBg' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
                    'cardHover' => 'hover:border-[#1B4332]',
                    'btnClass' => 'bg-slate-100 hover:bg-[#1B4332] text-slate-800 hover:text-white',
                ],
                [
                    'icon' => 'pin',
                    'format' => 'GeoJSON',
                    'title' => 'Titik Sarana Publik',
                    'description' => 'Sebaran koordinat sekolah, faskes, tempat ibadah, posko, dan sarana umum resmi.',
                    'route' => route('api.geojson.fasilitas'),
                    'external' => true,
                    'buttonLabel' => 'Unduh .GeoJSON',
                    'iconBg' => 'bg-sky-50 text-[#0369A1] border-sky-200/70',
                    'cardHover' => 'hover:border-[#0369A1]',
                    'btnClass' => 'bg-slate-100 hover:bg-[#0369A1] text-slate-800 hover:text-white',
                ],
                [
                    'icon' => 'store',
                    'format' => 'GeoJSON',
                    'title' => 'Titik UMKM & Ekonomi',
                    'description' => 'Geolokasi titik usaha binaan warga, kategori produk, dan kontak resmi WhatsApp.',
                    'route' => route('api.geojson.umkm'),
                    'external' => true,
                    'buttonLabel' => 'Unduh .GeoJSON',
                    'iconBg' => 'bg-orange-50 text-orange-700 border-orange-200/70',
                    'cardHover' => 'hover:border-orange-600',
                    'btnClass' => 'bg-slate-100 hover:bg-orange-700 text-slate-800 hover:text-white',
                ],
                [
                    'icon' => 'chart',
                    'format' => 'CSV',
                    'title' => 'Dataset Agregat Wilayah',
                    'description' => 'Tabel ringkasan demografi, rasio penduduk, jumlah RW, dan kondisi infrastruktur.',
                    'route' => route('satu-data.export-csv'),
                    'external' => false,
                    'buttonLabel' => 'Unduh .CSV',
                    'iconBg' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                    'cardHover' => 'hover:border-amber-500',
                    'btnClass' => 'bg-[#FFB703] hover:bg-amber-400 text-[#0F172A]',
                ],
            ];
        @endphp

        <div id="open-data-hub" class="space-y-6 pt-4">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
                <div class="space-y-1">
                    <h2 class="font-serif font-black text-2xl text-[#1B4332]">Katalog Unduh Data Terbuka (Open Data Hub)</h2>
                    <p class="text-sm text-slate-600">Unduh dataset resmi bebas royalti dalam format standar geospasial dan tabular.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold self-start sm:self-auto whitespace-nowrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Lisensi Terbuka CC-BY 4.0</span>
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                @foreach($openDataDatasets as $dataset)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 {{ $dataset['cardHover'] }} transition-colors flex flex-col justify-between gap-6">
                        <div class="space-y-3.5">
                            <div class="flex items-center justify-between gap-3">
                                <div class="w-10 h-10 rounded-xl border {{ $dataset['iconBg'] }} flex items-center justify-center flex-shrink-0">
                                    @if($dataset['icon'] === 'map')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                        </svg>
                                    @elseif($dataset['icon'] === 'pin')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    @elseif($dataset['icon'] === 'store')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                </div>
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">
                                    {{ $dataset['format'] }}
                                </span>
                            </div>

                            <div class="space-y-1.5">
                                <h3 class="font-serif font-bold text-base text-[#1B4332] leading-snug">
                                    {{ $dataset['title'] }}
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $dataset['description'] }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ $dataset['route'] }}"
                           @if($dataset['external']) target="_blank" rel="noopener noreferrer" @endif
                           class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl font-bold text-xs transition-colors {{ $dataset['btnClass'] }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>{{ $dataset['buttonLabel'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/satu-data-3d.js')
    @endpush
</x-layouts.app>
