<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Sistem Informasi & Profil Kelurahan Konda' }}</title>
    <meta name="description" content="{{ $description ?? 'Portal Pemetaan dan Pusat Informasi Publik Kelurahan Konda, Kabupaten Konawe Selatan' }}">

    <meta property="og:title" content="{{ $title ?? 'Sistem Informasi & Profil Kelurahan Konda' }}">
    <meta property="og:description" content="{{ $description ?? 'Portal Pemetaan dan Pusat Informasi Publik Kelurahan Konda, Sulawesi Tenggara' }}">
    <meta property="og:type" content="website">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F8FAFC] text-slate-900 font-sans text-base antialiased min-h-[100dvh] flex flex-col selection:bg-[#FFB703] selection:text-[#0F172A] overflow-x-hidden">

    <!-- Compact Top Utility Strip -->
    <div class="bg-[#0F172A] text-slate-100 text-sm">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 h-11 flex items-center justify-between gap-4">
            <div class="flex items-center gap-5 overflow-hidden">
                <a href="tel:04013124567" aria-label="Telepon Kantor Kelurahan Konda (0401) 3124567" class="inline-flex items-center gap-2 hover:text-[#FFB703] transition-colors whitespace-nowrap flex-shrink-0">
                    <svg class="w-4 h-4 text-[#FFB703] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="hidden sm:inline">(0401) 3124567</span>
                </a>
                <a href="mailto:kelurahan.konda@konaselkab.go.id" class="hidden lg:inline-flex items-center gap-2 hover:text-[#FFB703] transition-colors whitespace-nowrap flex-shrink-0 text-slate-200">
                    <span>kelurahan.konda@konaselkab.go.id</span>
                </a>
            </div>

            <div class="flex items-center gap-4 flex-shrink-0">
                <button type="button"
                        onclick="document.getElementById('sos-modal').classList.remove('hidden')"
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#B91C1C] hover:bg-rose-700 text-white font-semibold text-sm transition-colors whitespace-nowrap cursor-pointer">
                    <span>Darurat 24 Jam</span>
                </button>
                <a href="{{ route('pengaduan.cek') }}" class="hidden sm:inline-block hover:text-[#FFB703] transition-colors whitespace-nowrap text-slate-200">
                    Lacak Pengaduan
                </a>
                <a href="/admin" class="hidden lg:inline-block hover:text-[#FFB703] transition-colors whitespace-nowrap text-slate-200">
                    Portal Petugas
                </a>
                <a href="{{ route('pengaduan.index') }}" class="inline-flex items-center px-3.5 py-1 bg-[#FFB703] hover:bg-amber-400 text-[#0F172A] font-bold text-sm transition-colors whitespace-nowrap">
                    Layanan Pengaduan
                </a>
            </div>
        </div>
    </div>

    <!-- Single-Line Desktop Navigation Header -->
    <header class="bg-white sticky top-0 z-40 transition-colors">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-[72px] gap-4">
                <!-- Wordmark -->
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 flex-shrink-0 whitespace-nowrap">
                    <div class="w-9 h-9 bg-[#1B4332] flex items-center justify-center text-[#FFB703] flex-shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M12 8v8"/>
                            <path d="M8 12l4-4 4 4"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-lg text-[#0F172A] tracking-tight">Kelurahan Konda</span>
                </a>

                <!-- Desktop Single-Row Navigation (Preserves All Current Links Without Wrapping) -->
                <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-3.5 2xl:gap-5 text-sm font-medium text-slate-800 whitespace-nowrap">
                    <a href="{{ route('landing') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('landing') ? 'text-[#1B4332] font-bold' : '' }}">
                        Beranda
                    </a>

                    <div class="relative group/menu">
                        <a href="{{ route('landing') }}#profil" class="py-2 hover:text-[#1B4332] transition-colors inline-flex items-center gap-1 whitespace-nowrap">
                            <span>Profil</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover/menu:text-[#1B4332] transition-transform group-hover/menu:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-1 hidden group-hover/menu:block z-50">
                            <div class="bg-white shadow-lg p-2 min-w-[210px] space-y-1">
                                <a href="{{ route('landing') }}#profil" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Profil Wilayah &amp; Sejarah</a>
                                <a href="{{ route('landing') }}#program" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Harmoni &amp; Misi Warga</a>
                                <a href="{{ route('landing') }}#statistik" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Data Kependudukan</a>
                            </div>
                        </div>
                    </div>

                    <div class="relative group/menu">
                        <a href="{{ route('landing') }}#statistik" class="py-2 hover:text-[#1B4332] transition-colors inline-flex items-center gap-1 whitespace-nowrap">
                            <span>Program &amp; Timeline</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover/menu:text-[#1B4332] transition-transform group-hover/menu:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-1 hidden group-hover/menu:block z-50">
                            <div class="bg-white shadow-lg p-2 min-w-[220px] space-y-1">
                                <a href="{{ route('landing') }}#program" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Program Prioritas Warga</a>
                                <a href="{{ route('landing') }}#statistik" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Data Statistik Wilayah</a>
                                <a href="{{ route('berita.index') }}" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Agenda &amp; Kegiatan</a>
                            </div>
                        </div>
                    </div>

                    <div class="relative group/menu">
                        <a href="{{ route('peta.index') }}" class="py-2 hover:text-[#1B4332] transition-colors inline-flex items-center gap-1 whitespace-nowrap {{ request()->routeIs('peta.*') ? 'text-[#1B4332] font-bold' : '' }}">
                            <span>Fasilitas &amp; Peta</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover/menu:text-[#1B4332] transition-transform group-hover/menu:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                        <div class="absolute left-0 top-full pt-1 hidden group-hover/menu:block z-50">
                            <div class="bg-white shadow-lg p-2 min-w-[210px] space-y-1">
                                <a href="{{ route('landing') }}#fasilitas" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Fasilitas Wilayah</a>
                                <a href="{{ route('peta.index') }}" class="block px-3 py-2 text-sm text-slate-700 hover:bg-[#F4F8FD] hover:text-[#0F172A]">Peta Spasial Lengkap</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('layanan.index') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('layanan.*') ? 'text-[#1B4332] font-bold' : '' }}">
                        Layanan
                    </a>
                    <a href="{{ route('umkm.index') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('umkm.*') ? 'text-[#1B4332] font-bold' : '' }}">
                        UMKM
                    </a>
                    <a href="{{ route('satu-data.index') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('satu-data.*') ? 'text-[#1B4332] font-bold' : '' }}">
                        Satu Data
                    </a>
                    <a href="{{ route('dokumen.index') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('dokumen.*') ? 'text-[#1B4332] font-bold' : '' }}">
                        Dokumen
                    </a>
                    <a href="{{ route('berita.index') }}" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap {{ request()->routeIs('berita.*') ? 'text-[#1B4332] font-bold' : '' }}">
                        Kabar
                    </a>
                    <a href="{{ route('landing') }}#galeri" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap">
                        Galeri
                    </a>
                    <a href="{{ route('landing') }}#kontak" class="py-2 hover:text-[#1B4332] transition-colors whitespace-nowrap">
                        Kontak
                    </a>
                </nav>

                <!-- Mobile Hamburger Toggle -->
                <div class="flex items-center xl:hidden">
                    <button id="mobile-menu-btn" type="button" class="p-2.5 bg-[#F4F8FD] text-[#0F172A] hover:bg-slate-200 transition-colors" aria-label="Buka Menu Navigasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation Menu -->
        <div id="mobile-menu" class="hidden xl:hidden bg-white px-4 sm:px-6 py-5 shadow-xl space-y-4">
            <div class="grid grid-cols-2 gap-2.5 text-sm font-semibold text-slate-800">
                <a href="{{ route('landing') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Beranda</a>
                <a href="{{ route('landing') }}#profil" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Profil</a>
                <a href="{{ route('landing') }}#program" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Harmoni Warga</a>
                <a href="{{ route('landing') }}#statistik" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Statistik</a>
                <a href="{{ route('peta.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Fasilitas &amp; Peta</a>
                <a href="{{ route('layanan.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Layanan</a>
                <a href="{{ route('umkm.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">UMKM</a>
                <a href="{{ route('berita.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Kabar</a>
                <a href="{{ route('satu-data.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Satu Data</a>
                <a href="{{ route('verifikasi.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200">Cek Dokumen</a>
                <a href="{{ route('dokumen.index') }}" class="px-3.5 py-3 bg-[#F4F8FD] hover:bg-slate-200 col-span-2">Repositori Dokumen Publik</a>
            </div>
            <div class="pt-2 flex flex-col gap-2.5">
                <a href="{{ route('pengaduan.index') }}" class="w-full py-3 bg-[#FFB703] text-[#0F172A] text-center font-bold text-sm">
                    Layanan Pengaduan Warga
                </a>
                <a href="/admin" class="w-full py-3 bg-slate-100 text-slate-800 text-center font-semibold text-sm">
                    Masuk Panel Petugas
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Editorial Civic Footer -->
    <footer class="bg-[#0F172A] text-white pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-[#1B4332] flex items-center justify-center text-[#FFB703]">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="M12 8v8"/>
                                <path d="M8 12l4-4 4 4"/>
                            </svg>
                        </div>
                        <h4 class="font-display font-bold text-lg text-white">Kelurahan Konda</h4>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Portal Informasi Wilayah, Peta Spasial Fasilitas, dan Pelayanan Administrasi Publik Kecamatan Konda, Kabupaten Konawe Selatan, Sulawesi Tenggara.
                    </p>
                </div>

                <div class="space-y-3">
                    <h5 class="font-display font-bold text-base text-[#FFB703]">Navigasi Wilayah</h5>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('landing') }}" class="hover:text-white transition-colors">Beranda Utama</a></li>
                        <li><a href="{{ route('landing') }}#profil" class="hover:text-white transition-colors">Profil Kelurahan Konda</a></li>
                        <li><a href="{{ route('landing') }}#statistik" class="hover:text-white transition-colors">Data Kependudukan</a></li>
                        <li><a href="{{ route('landing') }}#galeri" class="hover:text-white transition-colors">Dokumentasi Wilayah</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h5 class="font-display font-bold text-base text-[#FFB703]">Layanan Publik</h5>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('layanan.index') }}" class="hover:text-white transition-colors">Administrasi &amp; Persuratan</a></li>
                        <li><a href="{{ route('peta.index') }}" class="hover:text-white transition-colors">Peta Fasilitas Spasial</a></li>
                        <li><a href="{{ route('pengaduan.index') }}" class="hover:text-white transition-colors">Pengaduan &amp; Aspirasi</a></li>
                        <li><a href="{{ route('umkm.index') }}" class="hover:text-white transition-colors">Sentra UMKM Lokal</a></li>
                        <li><a href="{{ route('dokumen.index') }}" class="hover:text-white transition-colors">Dokumen Publik KIP</a></li>
                        <li><a href="{{ route('berita.index') }}" class="hover:text-white transition-colors">Warta Wilayah</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h5 class="font-display font-bold text-base text-[#FFB703]">Kantor Pelayanan</h5>
                    <div class="space-y-2.5 text-sm text-slate-300">
                        <p>Jl. Poros Kendari–Konda No. 12, Kec. Konda, Kab. Konawe Selatan 93874</p>
                        <p><a href="tel:04013124567" class="hover:text-white font-semibold text-white">(0401) 3124567</a></p>
                        <p><a href="mailto:kelurahan.konda@konaselkab.go.id" class="hover:text-white">kelurahan.konda@konaselkab.go.id</a></p>
                        <p class="text-slate-400">Senin – Kamis 08.00–15.30 WITA &bull; Jumat 08.00–14.30 WITA</p>
                    </div>
                </div>
            </div>

            <!-- Open-Licensed Photography Credits & Copyright -->
            <div class="pt-6 space-y-3 text-sm text-slate-300">
                <p>
                    Sumber Foto Ilustrasi (<a href="https://commons.wikimedia.org/" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Wikimedia Commons</a>):
                    <a href="https://commons.wikimedia.org/wiki/File:Kantor_Kelurahan_Dulalowo_Timur.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">FahreziJasin (CC0)</a>,
                    <a href="https://commons.wikimedia.org/w/index.php?curid=3688116" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Achmad Rabin Taim (CC BY 2.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Roasted_coffee_beans.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">MarkSweep (PD)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Rattan_weaving_in_Tbulan_2023-04-14.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Wang Yu Ching (CC BY 2.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Rattan_baskets_Davao_City_D.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Rattan Baskets (CC BY-SA 4.0)</a>,
                    <a href="https://commons.wikimedia.org/w/index.php?curid=4072061" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Giancarlo Dessì (CC BY-SA 3.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Farmer_harvesting_rice,_Kampung_Rawa_2014-06-20.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Crisco 1492 (CC BY-SA 3.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Indonesia_Farmer-on-a-bicycle-01.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">CEphoto Uwe Aranas (CC BY-SA 3.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Gotong_Royong_Santri.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Azms 287 (CC BY 4.0)</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:PKL_Pasar_Purbalingga.jpg" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Tyo Satriany (CC BY-SA 4.0)</a>.
                </p>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-slate-400">
                    <p>&copy; {{ date('Y') }} Kelurahan Konda, Kabupaten Konawe Selatan. Seluruh Hak Cipta Dilindungi.</p>
                    <div class="flex items-center gap-6">
                        <a href="{{ route('landing') }}#profil" class="hover:text-white transition-colors">Profil Wilayah</a>
                        <a href="{{ route('landing') }}#kontak" class="hover:text-white transition-colors">Kontak Pelayanan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Emergency Contacts Modal -->
    <div id="sos-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80">
        <div class="bg-white max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4 pb-3">
                <div>
                    <p class="text-sm font-semibold text-rose-700">Siaga Tanggap Darurat 24 Jam</p>
                    <h3 class="font-display font-bold text-2xl text-slate-900">Kontak Gawat Darurat</h3>
                </div>
                <button type="button" onclick="document.getElementById('sos-modal').classList.add('hidden')" class="text-slate-500 hover:text-slate-900 px-2 py-1 text-2xl leading-none cursor-pointer" aria-label="Tutup">
                    &times;
                </button>
            </div>

            <p class="text-sm text-slate-700 leading-relaxed">
                Hubungi nomor di bawah untuk terhubung dengan layanan darurat terdekat di wilayah Kelurahan Konda.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <a href="tel:112" class="p-4 bg-rose-50 hover:bg-rose-100 transition-colors block">
                    <span class="text-sm text-rose-700 font-semibold block">Bebas Pulsa</span>
                    <strong class="font-bold text-slate-900 block text-base">Call Center 112</strong>
                </a>
                <a href="tel:08114051110" class="p-4 bg-[#F4F8FD] hover:bg-sky-100 transition-colors block">
                    <span class="text-sm text-[#0284C7] font-semibold block">Polsek Konda</span>
                    <strong class="font-bold text-slate-900 block text-base">0811-4051-110</strong>
                </a>
                <a href="tel:08114051112" class="p-4 bg-[#F4F8FD] hover:bg-emerald-100 transition-colors block">
                    <span class="text-sm text-emerald-700 font-semibold block">Koramil Konda</span>
                    <strong class="font-bold text-slate-900 block text-base">0811-4051-112</strong>
                </a>
                <a href="tel:04013124568" class="p-4 bg-[#F4F8FD] hover:bg-slate-200 transition-colors block">
                    <span class="text-sm text-slate-700 font-semibold block">Puskesmas UGD</span>
                    <strong class="font-bold text-slate-900 block text-base">(0401) 3124568</strong>
                </a>
                <a href="tel:113" class="p-4 bg-amber-50 hover:bg-amber-100 transition-colors block">
                    <span class="text-sm text-amber-800 font-semibold block">Pemadam Kebakaran</span>
                    <strong class="font-bold text-slate-900 block text-base">Damkar 113</strong>
                </a>
                <a href="tel:123" class="p-4 bg-[#F4F8FD] hover:bg-slate-200 transition-colors block">
                    <span class="text-sm text-slate-700 font-semibold block">Gangguan Listrik</span>
                    <strong class="font-bold text-slate-900 block text-base">PLN 123</strong>
                </a>
            </div>

            <div class="pt-2 text-center">
                <button type="button" onclick="document.getElementById('sos-modal').classList.add('hidden')" class="px-6 py-2.5 bg-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-300 transition-colors cursor-pointer">
                    Tutup Jendela Darurat
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
