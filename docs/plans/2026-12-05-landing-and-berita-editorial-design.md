# Desain Halaman Depan & Halaman Berita Editorial Anti-AI-Slop (Kelurahan Konda)

**Tanggal:** 2026-12-05  
**Status:** Disetujui Pengguna (*eksekusi*)  
**Cakupan:** Header navigasi publik ([layouts/app.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/components/layouts/app.blade.php)), seluruh seksi Halaman Depan ([pages/landing/index.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/pages/landing/index.blade.php) & `components/landing/*`), serta Halaman Berita & Detail Berita ([pages/berita/index.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/pages/berita/index.blade.php), [pages/berita/show.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/pages/berita/show.blade.php)).

---

## 1. Tujuan & Arah Visual

1. **Palet Editorial Modern Civic:** Menghilangkan warna krem berulang (`#FFF8E7`), efek glow blur dekoratif, emoji UI, dan pembulatan berlebih (`rounded-[32px]` / `rounded-[36px]`). Menggantinya dengan ritme bersih:
   - Kanvas terang bergantian: `#FFFFFF` <-> `#F4F8FD` (*ice-slate*).
   - Blok gelap kontras berkarakter (`#0F172A` / `#111827` / `#143527`) untuk Hero, Banner Header Berita, dan Galeri Coverflow + Dokumentasi.
   - Aksen fungsional terukur: **Biru Pelayanan (`#0284C7`)**, **Emas Civic (`#FFB703`)**, **Hijau Zamrud (`#1B4332`)**, serta pita aksen **Crimson/Red (`#B91C1C`)** khusus penanda dokumentasi acara di blok Coverflow.
2. **Referensi Halaman Berita (`Blog Insights` Style):**
   - Header foto gelap berujung bawah melengkung (`rounded-b-[32px]`) beserta subjudul & bilah pencarian ringkas.
   - **Lead Split Article:** Thumbnail `16:10` kiri berdampingan dengan kategori pill, judul display tajam, ringkasan, dan info penulis/unit kanan.
   - **Grid 3-Kolom Borderless Editorial:** Kartu berita bersih tanpa bingkai tebal; fokus penuh pada foto tajam, tanggal/kategori, judul, excerpt, dan author lockup.
3. **Referensi Halaman Depan — Galeri Coverflow & Banner Dokumentasi (`Review Photo` Style):**
   - **Coverflow Carousel 5-Kartu Tumpang-Tindih** di atas latar gelap `#111827`: kartu tengah penuh di depan (`z-30`) dengan pita label, diapit 2 kartu kiri & 2 kartu kanan berskala berjenjang, tombol `<` / `>`, klik kartu samping, dan dukungan swipe mobile.
   - **Full-Bleed Atmospheric Documentation Banner** tepat di bawah Coverflow: latar foto kegiatan ber-overlay gelap, mini-tautan cepat di kanan atas, dan pita judul horizontal tegas menuju layanan pengaduan & repositori dokumen.
4. **Kompatibilitas Penuh:** Menjaga 100% seluruh `pengaturan_bagian` toggle, selector JS Leaflet & carousel (`landing.js`, `#hero-carousel-container`, `#org-tree-canvas`), serta seluruh assertion tes (`Kelurahan Konda`, `Harmoni Warga`, `/berita`, `/berita/{slug}`).
