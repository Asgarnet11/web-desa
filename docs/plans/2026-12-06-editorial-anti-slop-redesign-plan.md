# Civic Editorial Anti-Slop Redesign Plan

> **Goal:** Merombak halaman depan (`/`) & layout publik sesuai spesifikasi `editorial-report` sehingga `inspect.mjs` mencapai **0 FAIL**, bebas foto salah konteks, bebas data fiktif, dan lolos seluruh PHPUnit test.

**Architecture:** Mengkonsolidasikan `pages/landing/index.blade.php` ke 8 section editorial berbeda komposisi, mengunduh seluruh foto berlisensi terbuka secara lokal ke `public/images/editorial/`, memperbarui `ProfilKelurahanSeeder.php`, mengaudit CSS global ke `16px` tanpa shadow/border dekoratif, dan memverifikasi dengan `inspect.mjs` + screenshot Desktop/Tablet/Mobile.

**Tech Stack:** Laravel 13 Blade Components, Tailwind CSS v4 (Vite), Vanilla JS, Wikimedia Commons/Openverse CC0/CC-BY imagery, PHPUnit 12, `tasteskill` `inspect.mjs`.

---

### Task 1: Asset Cleanup, Seeder Fix & Typography/CSS Foundation
- **Files:** `public/images/editorial/credits.json`, `database/seeders/ProfilKelurahanSeeder.php`, `resources/css/theme.css`, `resources/css/app.css`
- **Verify:** Hapus foto tak terpakai, update seeder ke `/images/editorial/*.jpg` agar UMKM/Profil/Galeri konsisten dengan DB (`php artisan db:seed` / test seeding), ubah body default CSS `16px`, hapus `.shadow-soft` / `.shadow-hover`.

### Task 2: Single-Line Navbar & Removal of Floating Sapa Konda Bot
- **Files:** `resources/views/components/layouts/app.blade.php`, hapus `<x-ui.sapa-konda />` (`resources/views/components/ui/sapa-konda.blade.php`)
- **Verify:** Strip atas bersih tanpa bar peringatan bertumpuk/emoji, seluruh 11 menu navbar tersusun satu baris rata tanpa terpotong 2 baris di 1280px/1440px, footer menampilkan tautan & kredit foto terbuka, zero emoji `🤖`.

### Task 3: Hero Overhaul & Section Consolidation (Hero + Profil/Harmoni + Coverflow)
- **Files:** `resources/views/pages/landing/index.blade.php`, `resources/views/components/landing/hero.blade.php`, `resources/views/components/landing/profil-sejarah.blade.php`, `resources/views/components/landing/galeri.blade.php`, `resources/views/components/landing/cta-banner.blade.php`
- **Verify:** Hero bersih tanpa `-mt-12` 5-card strip, tanpa pill kaca/gradien/dual-color headline; Profil memakai foto Kantor Kelurahan nyata & menyajikan fakta wilayah + *Harmoni Warga*; Coverflow memakai foto kegiatan lokal terkurasi.

### Task 4: Real Data Stats, Banded Layanan, Anti-Slop UMKM/Berita/Pengaduan
- **Files:** `resources/views/components/landing/peta-ringkas.blade.php`, `resources/views/components/landing/wilayah-statistik.blade.php`, `resources/views/components/landing/layanan.blade.php`, `resources/views/components/landing/umkm.blade.php`, `resources/views/components/landing/berita.blade.php`, `resources/views/components/landing/pengaduan-kontak.blade.php`, `resources/views/pages/berita/index.blade.php`, `resources/views/pages/berita/show.blade.php`
- **Verify:** Blok palsu `340 KK` dihapus total, pendidikan memakai tabel/baris seimbang tanpa kartu yatim piatu `DIPLOMA/SARJANA`, UMKM memakai foto asli kopi/rotan/hidroponik tanpa pill/tombol berulang, seluruh eyebrow & border/shadow berlebih dibersihkan.

### Task 5: Anti-Slop Browser Audit (`inspect.mjs` 0 FAIL), Full Test Suite & Visual Inspection
- **Files:** `tests/Feature/PublicPagesTest.php`, `docs/plans/task.md`
- **Verify:** `inspect.mjs` **0 FAIL** pada 1440px, 768px, 390px; inspeksi screenshot hasil `inspect.mjs`; `vendor/bin/pint --dirty --format agent`; `npm run build`; `php artisan test --compact`; refresh local seeded DB & push ke `origin/master`.
