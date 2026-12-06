@props(['data'])

@php
    $profil = $data['profil'] ?? null;
@endphp

<section id="kontak" class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-7 bg-[#F4F8FD] p-8 sm:p-10 space-y-6">
                <div class="space-y-2">
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-slate-900 leading-tight">
                        Sampaikan Aspirasi &amp; Laporan Warga
                    </h2>
                    <p class="text-base text-slate-700">
                        Laporan Anda ditindaklanjuti oleh tim Kelurahan Konda dan memperoleh nomor tiket pelacakan resmi.
                    </p>
                </div>

                @if(session('success'))
                    <div class="p-4 bg-emerald-100 text-emerald-950 text-sm font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('pengaduan.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-900">Nama Lengkap *</label>
                            <input type="text" name="nama_pelapor" required value="{{ old('nama_pelapor') }}"
                                   class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none"
                                   placeholder="Contoh: Budi Gunawan">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-900">Nomor WhatsApp / HP *</label>
                            <input type="text" name="telepon_pelapor" required value="{{ old('telepon_pelapor') }}"
                                   class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none"
                                   placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-900">Kategori Masalah *</label>
                            <select name="kategori" required class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none">
                                <option value="Infrastruktur">Infrastruktur (Jalan, PJU, Drainase)</option>
                                <option value="Kebersihan">Kebersihan &amp; Sampah Lingkungan</option>
                                <option value="Ketertiban">Ketertiban &amp; Keamanan</option>
                                <option value="Pelayanan">Pelayanan Administrasi</option>
                                <option value="Sosial">Bantuan Sosial &amp; Kesejahteraan</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-900">Lokasi Kejadian (RT / RW)</label>
                            <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                                   class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none"
                                   placeholder="Contoh: Jl. Poros Kendari–Konda RW 02">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-900">Judul Pengaduan *</label>
                        <input type="text" name="judul" required value="{{ old('judul') }}"
                               class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none"
                               placeholder="Ringkasan singkat kendala yang dilaporkan">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-900">Deskripsi Lengkap *</label>
                        <textarea name="isi" rows="4" required
                                  class="w-full px-4 py-3 bg-white border border-slate-300 focus:ring-2 focus:ring-[#0284C7] text-base outline-none"
                                  placeholder="Ceritakan kronologi atau penjelasan detail kendala..."></textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <button type="submit" class="px-7 py-3.5 bg-[#FFB703] hover:bg-amber-400 text-[#0F172A] font-bold text-base transition-colors cursor-pointer">
                            Kirim Pengaduan Resmi
                        </button>

                        <a href="{{ route('pengaduan.cek') }}" class="text-sm font-semibold text-[#0369A1] underline underline-offset-4 hover:text-slate-900">
                            Lacak Tiket Sebelumnya
                        </a>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 bg-[#F4F8FD] p-8 sm:p-10 space-y-6 self-start">
                <div class="space-y-1">
                    <h3 class="font-display font-bold text-2xl text-slate-900">Kantor Kelurahan Konda</h3>
                    <p class="text-base text-slate-700">Pusat Pelayanan Administrasi Warga</p>
                </div>

                <div class="space-y-4 text-base text-slate-800 leading-relaxed">
                    <div>
                        <span class="text-sm font-semibold text-slate-600 block">Alamat Kantor</span>
                        <p>{{ $profil?->alamat_kantor ?? 'Jl. Poros Kendari–Konda No. 12, Kec. Konda, Kab. Konawe Selatan, Sulawesi Tenggara 93874' }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-600 block">WhatsApp Resmi</span>
                        <p class="font-semibold text-slate-900">{{ $profil?->kontak_whatsapp ?? '08114051938' }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-600 block">Pos-el Resmi</span>
                        <p>{{ $profil?->kontak_email ?? 'kelurahan.konda@konaselkab.go.id' }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-slate-600 block">Jam Operasional</span>
                        <p>Senin – Kamis: 08.00 – 15.30 WITA &bull; Jumat: 08.00 – 14.30 WITA</p>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="https://wa.me/62{{ ltrim($profil?->kontak_whatsapp ?? '08114051938', '0') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center px-6 py-3.5 bg-[#0F172A] hover:bg-[#1B4332] text-white text-base font-semibold transition-colors">
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
