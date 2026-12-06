@php
    $profil = $data['profil'] ?? null;
    $officePhoto = $profil?->foto_kantor ?: '/images/editorial/kantor-kelurahan-dulalowo-timur.jpg';
    if (str_contains($officePhoto, 'images.unsplash.com')) {
        $officePhoto = '/images/editorial/kantor-kelurahan-dulalowo-timur.jpg';
    }
@endphp

<section id="profil" class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
        {{-- Editorial Split Row: Side Facts (4 col) + Wide Narrative (8 col) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-4 space-y-6 order-2 lg:order-1">
                <div class="space-y-1">
                    <p class="text-sm text-slate-600">Kode Wilayah Kemendagri</p>
                    <p class="font-display font-bold text-xl text-slate-900">74.05.07.1001</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm text-slate-600">Pembagian Wilayah</p>
                    <p class="font-display font-bold text-xl text-slate-900">14 RT dan 7 RW</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm text-slate-600">Jam Pelayanan Loket</p>
                    <p class="font-display font-bold text-xl text-slate-900">Senin – Jumat, 08.00 WITA</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm text-slate-600">Biaya Layanan Administrasi</p>
                    <p class="font-display font-bold text-xl text-[#1B4332]">Gratis (Rp 0)</p>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-6 order-1 lg:order-2">
                <h2 class="font-display font-bold text-3xl lg:text-4xl text-slate-900 leading-tight">
                    Kelurahan Konda
                </h2>

                <div class="space-y-4 text-base sm:text-lg text-slate-800 leading-relaxed max-w-3xl">
                    <p>
                        {{ $profil?->sejarah ?? 'Kelurahan Konda merupakan pusat pemerintahan Kecamatan Konda di Kabupaten Konawe Selatan, Sulawesi Tenggara. Terletak strategis pada koridor penghubung Kota Kendari dan Bandara Haluoleo, masyarakat Konda menjaga harmoni sosial antara kearifan lokal Tolaki dan kemajemukan warga dalam pembangunan wilayah.' }}
                    </p>
                    <p>
                        Seluruh layanan surat pengantar, pendataan kependudukan, serta penyaluran aspirasi publik dijalankan secara terbuka tanpa pungutan biaya dengan dukungan aparat kelurahan di tujuh Rukun Warga.
                    </p>
                </div>

                {{-- Integrated Program & Community Mission (#program anchors cleanly & preserves Harmoni Warga) --}}
                <div id="program" class="pt-4 grid grid-cols-1 sm:grid-cols-2 gap-6 bg-[#F4F8FD] p-6 sm:p-8">
                    <div class="space-y-2">
                        <h3 class="font-display font-bold text-lg text-slate-900">Harmoni Warga &amp; Gotong Royong</h3>
                        <p class="text-base text-slate-700 leading-relaxed">
                            Kebersamaan masyarakat menjaga keamanan lingkungan, posyandu terpadu, dan musyawarah pembangunan di setiap RT.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <h3 class="font-display font-bold text-lg text-slate-900">Ekonomi &amp; Pangan Lestari</h3>
                        <p class="text-base text-slate-700 leading-relaxed">
                            Penguatan pelaku UMKM kerajinan rotan, pengolah kopi lokal, serta pekarangan pangan rumah tangga di Konawe Selatan.
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-6 text-base font-semibold">
                    <a href="{{ route('layanan.index') }}" class="text-[#1B4332] underline underline-offset-8 decoration-2 hover:text-[#0284C7] transition-colors">
                        Lihat Daftar Layanan Publik
                    </a>
                    <a href="{{ route('peta.index') }}" class="text-slate-800 underline underline-offset-8 decoration-2 hover:text-[#0284C7] transition-colors">
                        Buka Peta Spasial Wilayah
                    </a>
                </div>
            </div>
        </div>

        {{-- Full-Width Clean Architectural Photograph (Zero Overlaid Badges or Glows) --}}
        <figure class="space-y-3">
            <div class="aspect-[16/8] sm:aspect-[21/9] overflow-hidden bg-slate-100">
                <img src="{{ $officePhoto }}"
                     alt="Gedung Kantor Pelayanan Kelurahan Konda dan halaman pelayanan masyarakat"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover object-center">
            </div>
            <figcaption class="text-sm text-slate-700">
                Ilustrasi gedung kantor pelayanan administrasi tingkat kelurahan. Alamat resmi kantor berada di Jl. Poros Kendari–Konda No. 12, Kecamatan Konda.
            </figcaption>
        </figure>
    </div>
</section>
