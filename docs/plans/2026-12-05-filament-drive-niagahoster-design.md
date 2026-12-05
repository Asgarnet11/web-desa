# Desain UI/UX Panel Admin & Login Kelurahan Konda (Google Drive + Split Member Card)

**Tanggal:** 2026-12-05  
**Status:** Disetujui Pengguna (*eksekusi sampai akar*)  
**Cakupan:** Seluruh panel Filament `/admin/*` (Halaman Login, Layout Shell Topbar & Sidebar, Dashboard 6 Peran, dan Tema Resource CRUD).

---

## 1. Tujuan & Prinsip Desain

1. **Identitas Visual Referensi Terpadu:**
   - **Halaman Login** mengadopsi tata letak split-card bersih bergaya *Member Area* (form underline minimalis + tombol gradien biru + gelombang organik & ilustrasi vektor isometrik di sisi kanan).
   - **Shell Admin & Dashboard** mengadopsi tata letak bergaya *Google Drive* (topbar putih ber-pencarian global di tengah, sidebar biru melengkung di kanan-atas dengan tombol aksi putih & metrik ringkas di kiri bawah, kartu *Quick Access* berbentuk folder, serta daftar tabel lapang bergaris tipis).
2. **Palet Warna Pilihan:** Biru Pelayanan (`#0284C7`) dipadukan aksen Indigo / Biru Tua (`#1E3A8A` – `#1D4ED8`) agar harmonis dengan modul layanan publik dan timeline stepper kelurahan.
3. **Full Responsive Desktop–Tablet–Mobile:**
   - Desktop (`>= 1024px`): Sidebar lengkung `rounded-tr-[36px]` tepat di bawah topbar penuh, *collapsible* ke mode ikon ringkas tanpa memecah layout.
   - Tablet & Mobile (`< 1024px`): *Slide-over drawer* bawaan Filament berlapis gradien biru seragam, bilah pencarian kompak, kartu 1–2 kolom, tabel aman gulir horizontal, dan Login tersusun vertikal tanpa ilustrasi melebar.
4. **Integritas Fungsional & Keamanan:** Tidak mengubah kebijakan RBAC, scoping `forCurrentUserWilayah()`, masking NIK/KK, proteksi data klinis Posyandu, maupun teks assertion wajib 6 peran pada suite pengujian.

---

## 2. Arsitektur Komponen

1. **Panel Konfigurasi & Global Search ([AdminPanelProvider.php](file:///home/serv/Projects/development/web%20desa/app/Providers/Filament/AdminPanelProvider.php)):**
   - Mengubah skema warna `primary => '#0284C7'`, `info => '#2563EB'`, mempertahankan semantik `success`, `warning`, `danger`.
   - Mendaftarkan `PanelsRenderHook::SIDEBAR_NAV_START` (tombol CTA putih menyesuaikan peran) dan `PanelsRenderHook::SIDEBAR_FOOTER` (2 metrik progress mutasi & aspirasi).
   - Mengaktifkan `$recordTitleAttribute` pada Resource aman (`PengaduanResource`, `UmkmResource`, `FasilitasResource`, `BeritaResource`, `DokumenPublikResource`, `MutasiPendudukResource`) agar pencarian global di topbar berfungsi nyata dan tetap patuh RBAC.
2. **Tema CSS Panel ([theme.css](file:///home/serv/Projects/development/web%20desa/resources/css/filament/admin/theme.css)):**
   - Topbar putih menyatu penuh, bilah pencarian berbentuk pil abu-abu terpusat di `lg+`.
   - Sidebar bergradien `#0284C7 -> #0369A1 -> #1E3A8A` dengan lengkung kanan-atas `36px` pada desktop dan dukungan mode *collapsed* maupun *mobile drawer*.
   - Restyle input underline & gradient CTA khusus `.konda-login-card`.
   - Penataan datar (*flat & airy*) pada kartu statistik dan tabel daftar Filament.
3. **Halaman Login Split ([Login.php](file:///home/serv/Projects/development/web%20desa/app/Filament/Pages/Auth/Login.php) & [login.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/filament/pages/auth/login.blade.php)):**
   - Melebarkan container ke `Width::FiveExtraLarge`, menyembunyikan header atas default agar brand & heading berada rapi di kolom kiri split-card.
   - Mempertahankan tombol akses cepat 6 akun demo (`lurah`, `operator`, `rt01`, `kader`, `admin`, `superadmin`) dalam grid pil kompak dan tautan kembali + UU PDP.
4. **Dashboard & Widget Peran ([Dashboard.php](file:///home/serv/Projects/development/web%20desa/app/Filament/Pages/Dashboard.php), [quick-actions-widget.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/filament/widgets/quick-actions-widget.blade.php), [role-header-widget.blade.php](file:///home/serv/Projects/development/web%20desa/resources/views/filament/widgets/role-header-widget.blade.php), [FasilitasKategoriChartWidget.php](file:///home/serv/Projects/development/web%20desa/app/Filament/Widgets/FasilitasKategoriChartWidget.php)):**
   - Widget Akses Cepat menggunakan kartu bergaya *Folder Quick Access* (kartu pertama gradien biru sorotan, 3 kartu berikutnya latar lembut bersih, plus pintasan sekunder ringkas).
   - Chart & header peran diselaraskan ke palet Biru Pelayanan & Indigo.
