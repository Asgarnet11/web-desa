# Landing Page & Berita Editorial Redesign Implementation Plan

**Goal:** Merombak Halaman Depan (`/`) dan Halaman Berita (`/berita` + `/berita/{slug}`) menjadi portal civic editorial yang rapi, modern, responsif, dan bebas kesan AI slop menggunakan palet putih/ice-slate (`#F4F8FD`), blok gelap Coverflow + Dokumentasi, serta aksen `#0284C7` & `#FFB703`.

**Architecture:** Menjaga seluruh controller dan `LandingPageData` tetap utuh; memodernisasi navigasi publik di `layouts/app.blade.php`, merancang ulang `pages/berita/index.blade.php` & `show.blade.php` dengan pola Featured Split + Editorial 3-Col Grid, membangun ulang `components/landing/galeri.blade.php` + `cta-banner.blade.php` sebagai Coverflow 5-kartu + Atmospheric Highlight Banner, lalu menyeragamkan seluruh komponen `components/landing/*` agar selaras dan bebas `#FFF8E7`.

**Tech Stack:** Laravel 13 Blade Components, Tailwind CSS v4 (Vite), Vanilla JS (Coverflow touch/click/keyboard navigation), PHPUnit 12, Laravel Pint.

---

### Task 1: Header Cleanup & Berita Editorial Redesign (`/berita` & `/berita/{slug}`)
- **Files:** `resources/views/components/layouts/app.blade.php`, `resources/views/pages/berita/index.blade.php`, `resources/views/pages/berita/show.blade.php`, `tests/Feature/PublicPagesTest.php`
- **Verify:** Dark rounded-b hero header, `#F4F8FD` editorial split lead + 3-col borderless grid, emoji-free tabs, clean detail page, `PublicPagesTest` passes.

### Task 2: Coverflow Photo Carousel & Atmospheric Documentation Banner (`galeri.blade.php` & `cta-banner.blade.php`)
- **Files:** `resources/views/components/landing/galeri.blade.php`, `resources/views/components/landing/cta-banner.blade.php`, `tests/Feature/PublicPagesTest.php`
- **Verify:** `#galeri-coverflow` 5-card overlapping portrait carousel (`<`/`>`, swipe, click-to-center, mobile-responsive focus) transitions cleanly into full-bleed atmospheric highlight banner (`PUSAT ASPIRASI & DOKUMENTASI KELURAHAN KONDA`).

### Task 3: Landing Top Rhythm — Hero, Profil-Sejarah, Visi-Misi, Layanan & Fasilitas Polish
- **Files:** `resources/views/components/landing/hero.blade.php`, `resources/views/components/landing/profil-sejarah.blade.php`, `resources/views/components/landing/visi-misi.blade.php`, `resources/views/components/landing/layanan.blade.php`, `resources/views/components/landing/fasilitas-grid.blade.php`
- **Verify:** All `#FFF8E7`, blur halos, and bloated shadows removed; `#hero-carousel-container` JS preserved; `'Harmoni Warga'` preserved; consistent `rounded-2xl border-slate-200` & crisp `#FFFFFF` / `#F4F8FD` alternation.

### Task 4: Landing Bottom Rhythm — Statistik, Berita Section, UMKM & Pengaduan-Kontak Editorial Polish
- **Files:** `resources/views/components/landing/wilayah-statistik.blade.php`, `resources/views/components/landing/berita.blade.php`, `resources/views/components/landing/umkm.blade.php`, `resources/views/components/landing/pengaduan-kontak.blade.php`, `resources/views/pages/landing/index.blade.php`
- **Verify:** Zero `#FFF8E7` anywhere on `/`, Berita landing matches editorial grid + agenda column, Pengaduan form keeps route & validations intact, clean spacing across desktop & mobile.

### Task 5: Full Verification, Visual Screenshots (`/` & `/berita`) & Push
- **Files:** `docs/plans/task.md`, `tests/Feature/PublicPagesTest.php`
- **Verify:** `vendor/bin/pint --dirty --format agent`, `npm run build`, `php artisan view:clear`, `php artisan test --compact`, live Chromium headless visual inspection on `/` and `/berita` (Desktop + Mobile), commit & push to `origin/master`.
