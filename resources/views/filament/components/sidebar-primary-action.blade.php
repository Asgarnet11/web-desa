@php
    use App\Enums\PeranUser;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $peran = $user?->peran;

    $cta = match ($peran) {
        PeranUser::Operator => ['label' => 'Verifikasi Mutasi', 'url' => '/admin/mutasi-penduduks'],
        PeranUser::Pimpinan => ['label' => 'Disposisi Aduan', 'url' => '/admin/pengaduans'],
        PeranUser::KetuaRtRw => ['label' => 'Lapor Mutasi Baru', 'url' => '/admin/mutasi-penduduks/create'],
        PeranUser::KaderKesehatan => ['label' => 'Catat Posyandu', 'url' => '/admin/pemantauan-kesehatans/create'],
        PeranUser::AdminWilayah => ['label' => 'Supervisi Wilayah', 'url' => '/admin/wilayahs'],
        PeranUser::SuperAdmin => ['label' => 'Tambah Aparatur', 'url' => '/admin/users/create'],
        default => ['label' => 'Pusat Layanan', 'url' => '/admin'],
    };
@endphp

@if ($user)
    <div class="drive-sidebar-cta-wrap">
        <a href="{{ $cta['url'] }}" class="drive-sidebar-cta" title="{{ $cta['label'] }}">
            <span class="drive-cta-icon" aria-hidden="true">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </span>
            <span class="drive-cta-label">{{ $cta['label'] }}</span>
        </a>
    </div>
@endif
