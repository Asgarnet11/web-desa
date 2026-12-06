# Civic Editorial Anti-Slop Redesign (`editorial-report`)

## Goal
Menghilangkan seluruh temuan *AI slop* yang terukur oleh `inspect.mjs` (**15 FAIL, 10 WARN -> 0 FAIL**) serta elemen visual berlebihan dan data kontradiktif pada portal publik **Kelurahan Konda**.

## Approved Product & Visual Decisions
1. **Penghapusan Elemen Berlebih (Approved A1):**
   - Hapus widget chatbot mengambang `Sapa Konda` (`🤖` di pojok kanan bawah) dari layout publik.
   - Hapus strip 5-ikon kartu yang menumpuk bagian bawah Hero (`-mt-12`).
   - Hapus blok hardcoded fiktif `Status Ketahanan Sosial & Bencana` (`340 KK PKH`, `99.2%`, `92.5%`) yang bertentangan dengan data riil penduduk `92 jiwa`.
   - Rampingkan beranda dari 14 section (13.9 layar) menjadi **8 section editorial padat & berbeda komposisi**, menjaga seluruh fungsi rute halaman penuh (`/peta`, `/layanan`, `/umkm`, `/satu-data`, `/dokumen`, `/berita`, `/pengaduan`) tetap utuh.
2. **Navigasi & Tipografi (Approved A2):**
   - Pertahankan seluruh tautan navbar utama (`Beranda`, `Profil`, `Program & Timeline`, `Fasilitas & Peta`, `Layanan`, `UMKM`, `Satu Data`, `Dokumen`, `Kabar`, `Galeri`, `Kontak`) tanpa memindahkannya ke dropdown tersembunyi, ditata dalam **satu baris tunggal bersih** (`whitespace-nowrap`, `14px` sentence case, tanpa kaca pembesar ganda).
   - Hilangkan seluruh **13 eyebrow/kicker** dan **44 label kap kecil**, satukan skala tipe ke **5 ukuran (`14 / 16 / 20 / 32 / 56px`)** dengan teks tubuh default **`16px`** dan kontras penuh `#0F172A` (`>=7:1`).
   - Hilangkan `box-shadow` pada elemen diam, `1px` border kartu dekoratif (garis tipis hanya pada input form & tabel), `backdrop-blur` berlapis, gradien latar/tombol, dan judul dua-warna.
3. **Aset Foto Lokal Terkurasi & Terverifikasi Visual:**
   - Ganti URL Unsplash rusak (`photo-1541888946425...`) serta foto ngawur (jam tangan untuk *Anyam Rotan*, neon *CAFE* untuk *Kopi Tolaki*, lumut hutan untuk *Kantor Kelurahan*, koridor korporat untuk *Hero*) dengan foto berlisensi CC0 / CC BY / CC BY-SA dari Wikimedia Commons / Openverse yang diunduh lokal ke `public/images/editorial/`, diverifikasi secara visual, dan dicantumkan kredit resminya di footer.

## 8-Section Editorial Architecture (`/`)
1. **Hero (`hero.blade.php`):** Foto asli perkantoran/panorama lokal (`loading="eager"`), scrim gelap rata (`bg-slate-950/60`), 1 `<h1>` satu warna (`<=2` baris), kalimat pengantar `18px`, 1 CTA datar solid.
2. **Profil & Harmoni Warga (`profil-sejarah.blade.php`):** Menggabungkan profil, misi komunitas (`Harmoni Warga`), fakta kode wilayah/jam layanan tanpa icon cards, foto asli Kantor Kelurahan (`kantor-kelurahan-dulalowo-timur.jpg`), serta tautan struktur/profil lengkap.
3. **Galeri Coverflow & Banner Dokumentasi (`galeri.blade.php` & `cta-banner.blade.php`):** Karosel Coverflow 5-kartu gelap dengan foto kegiatan Indonesia nyata, berlanjut ke banner `#documentation-highlight-banner`.
4. **Peta Fasilitas & Batas Wilayah (`peta-ringkas.blade.php`):** Peta interaktif Leaflet (`#landing-map`) langsung menjadi titik fokus visual + anchor `#fasilitas`.
5. **Data Kependudukan Riil (`wilayah-statistik.blade.php`):** Total jiwa riil, komposisi gender, sebaran usia, dan **daftar/tabel seimbang** tingkat pendidikan (tanpa kotak yatim piatu `DIPLOMA/SARJANA` dan tanpa `340 KK`).
6. **Layanan Bebas Biaya & Sentra UMKM (`layanan.blade.php` & `umkm.blade.php`):**
   - `layanan.blade.php`: daftar baris editorial bernada selang-seling tanpa kartu ikon identik.
   - `umkm.blade.php`: foto asli sangrai kopi (`roasted-coffee-beans.jpg`), anyaman rotan (`rattan-weaving-in-tbulan-2023-04-14.jpg`), hidroponik (`hydroponic-g11.jpg`), tanpa pill menimpa foto maupun tombol identik berulang.
7. **Kabar Terkini & Agenda (`berita.blade.php`):** Berita unggulan + daftar kabar/agenda bersih selaras dengan halaman `/berita`.
8. **Pengaduan Warga & Footer (`pengaduan-kontak.blade.php` + footer):** Form aspirasi resmi dengan bidang input bersih + kontak kelurahan dan kredit lisensi foto terbuka di footer.
