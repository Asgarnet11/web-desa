@php
    use App\Enums\StatusPengaduan;
    use App\Enums\StatusVerifikasi;
    use App\Enums\TingkatRisikoKesehatan;
    use App\Models\MutasiPenduduk;
    use App\Models\PemantauanKesehatan;
    use App\Models\Pengaduan;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $mutasiTotal = 0;
    $mutasiApproved = 0;
    $secondLabel = 'Aduan Selesai';
    $secondText = '0 dari 0 tiket';
    $secondPercent = 100;

    if ($user) {
        $mutasiQuery = MutasiPenduduk::forCurrentUserWilayah();
        $mutasiTotal = (clone $mutasiQuery)->count();
        $mutasiApproved = (clone $mutasiQuery)->where('status_verifikasi', StatusVerifikasi::Terverifikasi->value)->count();
        $mutasiPercent = $mutasiTotal > 0 ? (int) round(($mutasiApproved / $mutasiTotal) * 100) : 100;

        if ($user->isKaderKesehatan()) {
            $bumilAktif = PemantauanKesehatan::forCurrentUserWilayah()->sedangAktif()->where('kategori', 'ibu_hamil')->count();
            $bumilResti = PemantauanKesehatan::forCurrentUserWilayah()->sedangAktif()
                ->where('kategori', 'ibu_hamil')
                ->whereIn('status_risiko', [TingkatRisikoKesehatan::Kek, TingkatRisikoKesehatan::RisikoTinggi])
                ->count();
            $normal = max(0, $bumilAktif - $bumilResti);
            $secondLabel = 'Pemantauan Bumil';
            $secondText = "{$bumilAktif} aktif · {$bumilResti} Resti";
            $secondPercent = $bumilAktif > 0 ? (int) round(($normal / $bumilAktif) * 100) : 100;
        } else {
            $aduanTotal = Pengaduan::count();
            $aduanSelesai = Pengaduan::where('status', StatusPengaduan::Selesai)->count();
            $secondLabel = 'Aduan Tertangani';
            $secondText = "{$aduanSelesai} dari {$aduanTotal} tiket";
            $secondPercent = $aduanTotal > 0 ? (int) round(($aduanSelesai / $aduanTotal) * 100) : 100;
        }
    }
@endphp

@if ($user)
    <div class="drive-sidebar-metrics">
        <div class="drive-metrics-heading">RINGKASAN WILAYAH</div>

        <div class="drive-metric-block">
            <div class="drive-metric-row">
                <span>Mutasi Tersahkan</span>
                <span class="tabular-nums">{{ $mutasiPercent }}%</span>
            </div>
            <div class="drive-metric-track">
                <div class="drive-metric-fill" style="width: {{ max(6, $mutasiPercent) }}%"></div>
            </div>
            <div class="drive-metric-sub tabular-nums">{{ $mutasiApproved }} dari {{ $mutasiTotal }} ajuan disetujui</div>
        </div>

        <div class="drive-metric-block">
            <div class="drive-metric-row">
                <span>{{ $secondLabel }}</span>
                <span class="tabular-nums">{{ $secondPercent }}%</span>
            </div>
            <div class="drive-metric-track">
                <div class="drive-metric-fill drive-metric-fill-alt" style="width: {{ max(6, $secondPercent) }}%"></div>
            </div>
            <div class="drive-metric-sub tabular-nums">{{ $secondText }}</div>
        </div>

        <a href="/satu-data" target="_blank" rel="noopener noreferrer" class="drive-metrics-link">
            <span>Buka Satu Data</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10" />
            </svg>
        </a>
    </div>
@endif
