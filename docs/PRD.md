# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar belakang dan tujuan
Portal profil resmi Politeknik Negeri Banjarmasin (Poliban) sebagai pusat informasi kampus, program studi, fasilitas, berita, serta penghubung antara mahasiswa/alumni dengan mitra industri melalui katalog lowongan magang yang kontennya dikelola secara terpusat oleh admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra industri
- Editor: mengelola berita, pengumuman, mitra industri, dan lowongan magang
- Admin: mengelola seluruh konten portal dan manajemen pengguna

## 3. Fitur publik
- Beranda: hero slider, sambutan pimpinan, berita terbaru, pengumuman, program studi, fasilitas, ringkasan mitra industri & lowongan magang aktif, testimoni, footer berisi tautan sistem informasi
- Profil: visi, misi, dan gambaran umum institusi
- Program studi: daftar dan detail program studi
- Fasilitas: daftar fasilitas kampus
- Berita: daftar dengan pencarian, paginasi, dan halaman detail berbasis slug
- Mitra Industri & Lowongan Magang (Modul Khusus):
  - Daftar mitra industri (nama, logo, bidang usaha, deskripsi, website)
  - Daftar lowongan magang dengan filter mitra/status aktif, batas pendaftaran, dan halaman detail (posisi, persyaratan, kuota, cara melamar)

## 4. Fitur admin
Login, logout, dashboard ringkasan statistik, serta CRUD lengkap untuk:
hero slider, sambutan pimpinan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan sistem, pengguna, mitra industri (`partners`), dan lowongan magang (`internships`).

## 5. Hak akses
- Admin: akses penuh ke semua modul termasuk manajemen pengguna
- Editor: hanya mengelola berita, pengumuman, mitra industri, dan lowongan magang; ditolak (403) saat mengakses manajemen pengguna dan pengaturan khusus admin

## 6. Data
- Tabel inti: `users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`
- Tabel modul khusus: `partners` (id, name, slug, logo, industry, website, description, is_active, timestamps) dan `internships` (id, partner_id FK, title, slug, location, duration, deadline, quota, description, requirements, apply_url, status, timestamps)

## 7. Kebutuhan non-fungsional
Responsif (360 px dan 1366 px), validasi di server (Form Request), proteksi CSRF, hash password, paginasi, slug unik, kode portabel ke PostgreSQL (gunakan Eloquent, hindari raw SQL khusus MySQL).

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), lalu PostgreSQL (Supabase) + Supabase Storage (S3) dan Vercel (online).

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran, dan sistem pengiriman berkas lamaran magang langsung di portal.

## 10. Kriteria selesai
- Semua konten yang disimpan admin tampil di halaman publik
- Halaman `/mitra` dan `/magang` menampilkan data dari `partners` dan `internships` beserta filter aktif
- Editor ditolak (403) saat membuka manajemen pengguna
- Minimal 5 feature test lulus termasuk uji 403 editor
- Tampilan rapi pada lebar 360 px dan 1366 px