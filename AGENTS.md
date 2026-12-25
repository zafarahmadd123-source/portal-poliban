# Aturan proyek
Peran: kamu pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) & PostgreSQL (Supabase).
Institusi: Politeknik Negeri Banjarmasin (modul khusus: mitra industri `partners` dan lowongan magang `internships`).

Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL, backtick, dan fungsi khusus MySQL; pastikan query portabel ke PostgreSQL.
- Jangan menulis kredensial di kode; gunakan .env.
- Unggah file menggunakan Storage dengan disk dari konfigurasi (`config('filesystems.default')`), bukan path tetap.
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana dulu.
- Setelah selesai, jalankan pengujian (`php artisan test`) dan laporkan berkas yang berubah.