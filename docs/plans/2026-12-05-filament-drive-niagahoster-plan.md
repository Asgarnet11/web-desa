# Redesign Dashboard & Login Filament (Google Drive + Niagahoster Split) Implementation Plan

**Goal:** Merombak tampilan Login menjadi kartu split-screen modern (underline form + gelombang organik biru-indigo) dan seluruh panel `/admin/*` menjadi tata letak bergaya Google Drive (topbar putih + global search pil, sidebar biru melengkung dengan CTA putih & meter ringkas, serta kartu folder *Quick Access*) yang sepenuhnya responsif.

**Architecture:** Menggunakan tema Vite CSS native Filament 5 (`resources/css/filament/admin/theme.css`), `PanelsRenderHook` di `AdminPanelProvider`, kustomisasi `Login` + `login.blade.php`, pengaktifan `$recordTitleAttribute` untuk Global Search topbar, serta pembaruan tampilan widget Dashboard & chart agar seragam biru-indigo di semua peran tanpa memutus logika RBAC/UU PDP.

**Tech Stack:** Laravel 13, Filament 5.11, Livewire 4, Tailwind CSS v4 (Vite), PHPUnit 12, Laravel Pint.

---

### Task 1: Split-Screen Responsive Login Page (`Login.php` + `login.blade.php`)
- **Files:** `app/Filament/Pages/Auth/Login.php`, `resources/views/filament/pages/auth/login.blade.php`, `resources/css/filament/admin/theme.css` (login section), `tests/Feature/AuthorizationAndRolesTest.php`
- **Verify:**
  - `Login::getMaxContentWidth()` mengembalikan `Width::FiveExtraLarge` dan `hasLogo()` mengembalikan `false` (logo diletakkan di kolom kiri split-card).
  - Test `test_login_page_renders_with_official_identity_and_demo_switchers` dan assertions baru untuk elemen split-card & responsive layout lulus.

### Task 2: Global Search Enablement, Panel Colors & Sidebar Hooks (`AdminPanelProvider.php`, Resources, Hook Views)
- **Files:** `app/Providers/Filament/AdminPanelProvider.php`, `resources/views/filament/components/brand-logo.blade.php`, `resources/views/filament/components/sidebar-primary-action.blade.php` (new), `resources/views/filament/components/sidebar-metrics-footer.blade.php` (new), Resource files (`PengaduanResource`, `UmkmResource`, `FasilitasResource`, `BeritaResource`, `DokumenPublikResource`, `MutasiPendudukResource`), `tests/Feature/AuthorizationAndRolesTest.php`
- **Verify:**
  - Warna panel `#0284C7` + `#2563EB`.
  - Sidebar render hooks aktif menampilkan tombol CTA sesuai peran & 2 meter ringkas data wilayah tanpa error bagi 6 peran.
  - Global search merespons query aman tanpa melanggar RBAC/UU PDP.

### Task 3: Curved Blue Sidebar, Pill Topbar Search & Responsive Shell CSS (`theme.css`)
- **Files:** `resources/css/filament/admin/theme.css`
- **Verify:**
  - Desktop (`>= 1024px`): Sidebar biru gradien `#0284C7 -> #1E3A8A` ber-radius kanan atas `36px`, mode collapsed merapikan tombol CTA & menyembunyikan meter tanpa overflow, topbar putih memusatkan global search pil.
  - Mobile (`< 1024px`): Drawer mobile memakai gradien biru & kontras teks putih terbaca, topbar responsif bebas horizontal overflow, form & tabel responsif.
  - Kompilasi `npm run build` sukses dengan exit code 0.

### Task 4: Google Drive Folder Quick Access & Dashboard Widget Harmonization
- **Files:** `app/Filament/Pages/Dashboard.php`, `resources/views/filament/widgets/role-header-widget.blade.php`, `resources/views/filament/widgets/quick-actions-widget.blade.php`, `app/Filament/Widgets/FasilitasKategoriChartWidget.php`, `tests/Feature/AuthorizationAndRolesTest.php`, `tests/Feature/KependudukanRealtimeTest.php`
- **Verify:**
  - Kartu *Quick Access* menampilkan siluet folder tab dengan kartu utama biru gradien & kartu sekunder lembut untuk seluruh 6 peran (`Pimpinan`, `Operator`, `KetuaRtRw`, `KaderKesehatan`, `AdminWilayah`, `SuperAdmin`).
  - Seluruh chart, badge, dan tabel harmonis dengan warna `#0284C7` / Indigo serta lulus seluruh test akses 6 peran.

### Task 5: Full Verification, Live HTTP Check, Cleanup & Final Commit
- **Files:** `docs/plans/task.md`, `tests/Feature/*`
- **Verify:** `vendor/bin/pint --dirty --format agent`, `npm run build`, `php artisan view:clear`, `php artisan test --compact`, cek HTML live di `/admin/login` dan `/admin`.
