---
name: "Portal Poliban — Sistem Desain"
description: "Sistem desain resmi Politeknik Negeri Banjarmasin dengan estetika 3D glassmorphism bergaya iOS, kontras tinggi, dan orientasi vokasi-industri."
---

## Overview

Sistem desain ini dirancang untuk Portal Web Politeknik Negeri Banjarmasin (Poliban) dengan karakter **resmi, modern, bersih, dan berorientasi vokasi serta industri**. Target penggunanya mencakup sivitas akademika (mahasiswa dan dosen aktif), calon mahasiswa serta masyarakat umum, dan mitra industri maupun alumni.

Pendekatan visual memadukan **Glassmorphism halus bergaya iOS**—permukaan kaca buram transparan (*frosted glass*), *border* tipis bercahaya, bayangan lembut bernuansa biru tua, dan sudut membulat—di atas latar gradien abu-abu kebiruan yang bersih (`#F8FAFC` ke `#E2E8F0`). Kontras teks dijaga tetap tinggi agar informasi akademik dan layanan portal selalu mudah dibaca. Antarmuka menggunakan mode terang (*light mode*) secara default.

## Colors

Palet warna berpusat pada biru tua institusional Poliban (`#003366`) sebagai warna utama yang memancarkan wibawa dan kepercayaan, dipadukan dengan kuning emas (`#F59E0B`) sebagai aksen untuk penanda status penting, badge vokasi, dan sorotan interaktif. Latar belakang menggunakan gradien lembut dari `#F8FAFC` ke `#E2E8F0` agar efek kaca buram terlihat menonjol.

- **Primary (`#003366`):** Digunakan untuk tombol utama, judul penting, dan elemen identitas institusi, dipasangkan dengan teks putih (`#FFFFFF`).
- **Secondary / Accent (`#F59E0B`):** Digunakan secara terukur untuk penekanan, lencana prestasi, dan indikator aktif, dipasangkan dengan teks gelap (`#2A1700`) agar memenuhi standar kontras WCAG AA.
- **Surface & Glass:** Permukaan dasar menggunakan `#F8FAFC` hingga `#E2E8F0`, sementara kartu mengambang menggunakan putih semi-transparan dengan efek blur dan teks gelap (`#0F172A`).
- **Status Colors:** Warna fungsional untuk umpan balik sistem (sukses, peringatan, galat) dipisahkan dari warna merek.

```yaml
colors:
  poliban-blue: "#003366"
  poliban-gold: "#F59E0B"
  canvas-start: "#F8FAFC"
  canvas-end: "#E2E8F0"
  primary: "#003366"
  on-primary: "#FFFFFF"
  primary-container: "#D5E3FF"
  on-primary-container: "#001B3C"
  primary-hover: "#001B3C"
  secondary: "#F59E0B"
  on-secondary: "#2A1700"
  secondary-container: "#FFEEDE"
  on-secondary-container: "#472A00"
  surface: "#F8FAFC"
  surface-container-low: "#F1F5F9"
  surface-container: "#E2E8F0"
  surface-container-high: "#CBD5E1"
  surface-glass: "#FFFFFF"
  on-surface: "#0F172A"
  on-surface-variant: "#38485D"
  outline: "#64748B"
  outline-variant: "#CBD5E1"
  success: "#15803D"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Sistem tipografi memadukan **Wix Madefor Display** untuk judul yang tegas dan modern dengan **Instrument Sans** untuk keterbacaan optimal pada teks isi, formulir, dan tabel akademik. **Source Code Pro** digunakan untuk kode mata kuliah, NIM/NIP, dan angka teknis.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.4px
  display-md-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** 12 kolom (lebar maksimum `1280px`) pada tampilan desktop dengan margin halaman `24px` dan jarak antar kolom `24px`. Skala jarak berbasis kelipatan `8px` menjaga ritme visual tetap terstruktur dan rapi di seluruh halaman portal.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Glassmorphism 3D bergaya iOS**:
- **Navbar Mengambang:** Kapsul melayang dengan latar putih semi-transparan (`bg-surface-glass/75`), `backdrop-blur-xl`, border tipis bercahaya (`border-white/70`), dan bayangan lembut bernuansa biru tua.
- **Kartu Mengambang & Form Login:** Menggunakan permukaan kaca buram (`bg-surface-glass/75 backdrop-blur-xl`), border atas-kiri lebih terang untuk efek 3D bevel halus, dan bayangan ambient lembut agar elemen terasa melayang di atas latar gradien `#F8FAFC`–`#E2E8F0`.
- **Kontras Terjamin:** Di atas panel kaca, teks utama selalu menggunakan `#0F172A` atau `#003366` dengan opasitas panel minimal 75% sehingga keterbacaan tidak pernah terganggu.

## Shapes

Sudut membulat yang lembut mencerminkan estetika iOS modern sekaligus ramah dan profesional:
- Tombol dan tautan navigasi menggunakan bentuk kapsul penuh (`full: 9999px`) atau sudut membulat `12px`.
- Kartu layanan dan form login menggunakan sudut membulat besar (`lg: 20px` hingga `xl: 28px`).
- Input formulir menggunakan sudut `md: 16px` atau `DEFAULT: 12px`.

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 16px
  lg: 20px
  xl: 28px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat halus, responsif, dan fungsional—hanya menganimasikan `transform`, `opacity`, dan `color` tanpa mengganggu tata letak.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Resmi, informatif, lugas, dan berorientasi solusi untuk dunia pendidikan vokasi dan industri.
- **Kapitalisasi:** *Sentence case* untuk judul bagian, label tombol, dan tautan navigasi; *Title Case* hanya untuk nama resmi jurusan, program studi, dan sistem layanan (mis. *Teknik Informatika*, *SIAKAD Poliban*).
- **Label aksi:** Gunakan frasa kata kerja yang jelas dan spesifik (mis. *Masuk ke Portal*, *Jelajahi Program Studi*, *Lihat Jadwal Kuliah*, *Unduh Kalender Akademik*).
- **Format angka & tanggal:** Gunakan format Indonesia (`dd MMMM yyyy`, mis. `25 Desember 2026`, serta tanda titik untuk ribuan dan koma untuk desimal pada nilai/IPK seperti `3,84`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `components/badge.html` — `badge-numeric`, `badge-status-success`, `badge-status-accent`, `badge-dot`
- **Button** → `components/button.html` — `button-primary`, `button-primary-disabled`, `button-secondary`, `button-accent`, `button-icon`, `button-with-icon`
- **Card** → `components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `components/table.html` — `table-standard`
- **Typography** → `components/typography.html` — `typography-display`, `typography-body`, `typography-label`

## Fonts & Icons (CDN)

Seluruh halaman HTML di `screens/` memuat font dan ikon berikut:

- **Wix Madefor Display** (`600;700`): `https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap`
- **Instrument Sans** (`400;600`): `https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap`
- **Source Code Pro** (`500`): `https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap`
- **Material Symbols Outlined** (`wght 100..700`, `FILL 0..1`): `https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block`

Konfigurasi token Tailwind siap pakai tersedia di [`tailwind.config.js`](./tailwind.config.js).

## Glassmorphism Utility Patterns

Kelas Tailwind yang digunakan secara konsisten pada 3 halaman hasil ekspor Stitch:

- **Canvas / Latar Belakang (`<body>`):**
  `min-h-screen bg-gradient-to-br from-canvas-start via-surface-container-low to-canvas-end text-on-surface font-body antialiased relative overflow-x-hidden`
- **Header & Navbar Kapsul Mengambang:**
  `<header class="sticky top-4 z-30 px-page-margin pt-4">`
  `<nav class="max-w-7xl mx-auto px-gutter-md py-2.5 rounded-full bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex items-center justify-between gap-gutter-md">`
- **Permukaan Kaca Buram (Kartu / Panel / Form):**
  `bg-surface-glass/70` hingga `bg-surface-glass/90` dipadukan dengan `backdrop-blur-md` atau `backdrop-blur-xl`, border `border-surface-glass` atau `border-outline-variant/50`, serta sudut `rounded-lg` (`20px`) hingga `rounded-xl` (`28px`).
- **Footer:**
  Border atas halus `border-t border-outline-variant/50` dengan tautan ringkas di sisi kanan.

## Daftar Halaman & Tangkapan Layar (Stitch ID: `4700189899879994599`)

| Halaman | Ukuran Canvas | HTML | Tangkapan Layar |
| :--- | :--- | :--- | :--- |
| Beranda Publik & Info Kampus | 1280 × 1966 | [`screens/beranda-publik/BerandaPublik.html`](./screens/beranda-publik/BerandaPublik.html) | [`screenshots/beranda-publik.webp`](./screenshots/beranda-publik.webp) |
| Portal SSO & Gerbang Layanan | 1280 × 1039 | [`screens/portal-sso-layanan/PortalSsoLayanan.html`](./screens/portal-sso-layanan/PortalSsoLayanan.html) | [`screenshots/portal-sso-layanan.webp`](./screenshots/portal-sso-layanan.webp) |
| Dashboard Mahasiswa & Akademik | 1280 × 1115 | [`screens/dashboard-mahasiswa/DashboardMahasiswa.html`](./screens/dashboard-mahasiswa/DashboardMahasiswa.html) | [`screenshots/dashboard-mahasiswa.webp`](./screenshots/dashboard-mahasiswa.webp) |

Aset gambar lokal yang dirujuk oleh HTML:
- [`uploads/poliban-logo-75f841.jpg`](./uploads/poliban-logo-75f841.jpg) — Logo resmi Poliban
- [`images/hero_kampus_poliban.jpg`](./images/hero_kampus_poliban.jpg) — Foto hero kampus
- [`images/lab_vokasi_industri.jpg`](./images/lab_vokasi_industri.jpg) — Foto laboratorium vokasi/industri
- [`images/avatar_mahasiswa.jpg`](./images/avatar_mahasiswa.jpg) — Avatar mahasiswa

> **Catatan keselarasan dengan `docs/PRD.md`:** Proyek Stitch ini menyediakan 3 layar referensi visual utama (Beranda Publik, Portal SSO/Login, dan Dashboard). Saat masuk tahap implementasi Laravel nanti, halaman lain yang disyaratkan PRD (Profil, daftar/detail Program Studi, Fasilitas, Berita dengan pencarian & paginasi, `/mitra` Mitra Industri, `/magang` Lowongan Magang, Login Admin, serta Dashboard Admin CRUD lengkap) perlu disusun menggunakan token dan komponen dari `design/DESIGN.md` ini.
> **Catatan aset foto:** Foto `lab_vokasi_industri.jpg` dari Stitch menampilkan papan nama institusi lain; ganti dengan dokumentasi resmi Poliban saat produksi.
