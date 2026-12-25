<?php

namespace App\Http\Controllers\PublicSite\Concerns;

trait ProvidesPortalSampleData
{
    protected function heroSlides(): array
    {
        return [
            [
                'badge' => 'Kampus Vokasi Unggulan Kalimantan Selatan',
                'title' => 'Pendidikan Vokasi Unggul, Siap Kerja & Berdaya Saing Industri',
                'description' => 'Politeknik Negeri Banjarmasin (Poliban) mencetak tenaga profesional terapan di bidang rekayasa dan tata niaga melalui kurikulum berbasis proyek industri dan sertifikasi kompetensi nasional.',
                'image' => asset('images/hero_kampus_poliban.jpg'),
                'image_alt' => 'Gedung Kampus Politeknik Negeri Banjarmasin',
                'primary_button' => [
                    'label' => 'Jelajahi Program Studi',
                    'url' => route('study-programs.index'),
                ],
                'secondary_button' => [
                    'label' => 'Lihat Lowongan Magang',
                    'url' => route('internships.index'),
                ],
            ],
            [
                'badge' => 'Teaching Factory & Laboratorium Terapan',
                'title' => 'Belajar Langsung di Lingkungan Industri',
                'description' => 'Lebih dari 65% kurikulum vokasi ditempuh melalui praktik laboratorium, bengkel kerja, dan proyek nyata bersama mitra industri untuk membangun kompetensi yang relevan dengan kebutuhan dunia kerja.',
                'image' => asset('images/lab_vokasi_industri.jpg'),
                'image_alt' => 'Mahasiswa Poliban praktik di laboratorium vokasi industri',
                'primary_button' => [
                    'label' => 'Lihat Fasilitas Kampus',
                    'url' => route('facilities.index'),
                ],
                'secondary_button' => [
                    'label' => 'Tentang Poliban',
                    'url' => route('profile'),
                ],
            ],
            [
                'badge' => 'Sinergi Industri & Sertifikasi Kompetensi',
                'title' => 'Kolaborasi Riset Terapan dan Magang Bersertifikat',
                'description' => 'Melalui LSP P1 Poliban dan kemitraan dengan perusahaan energi, pertambangan, perbankan, serta teknologi informasi, mahasiswa memperoleh pengalaman kerja sekaligus pengakuan kompetensi.',
                'image' => asset('images/hero_kampus_poliban.jpg'),
                'image_alt' => 'Suasana kampus Politeknik Negeri Banjarmasin',
                'primary_button' => [
                    'label' => 'Lihat Mitra Industri',
                    'url' => route('partners.index'),
                ],
                'secondary_button' => [
                    'label' => 'Cari Lowongan Magang',
                    'url' => route('internships.index'),
                ],
            ],
        ];
    }

    protected function institutionStats(): array
    {
        return [
            ['value' => '5 Jurusan', 'label' => 'Rekayasa & Tata Niaga'],
            ['value' => '18 Prodi', 'label' => 'Jenjang D3 & D4 Terapan'],
            ['value' => '120+ Mitra', 'label' => 'Industri & BUMN Nasional'],
            ['value' => '89,4%', 'label' => 'Serapan Lulusan < 6 Bulan'],
        ];
    }

    protected function leadershipGreeting(): array
    {
        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'title' => 'Menyiapkan Tenaga Vokasi yang Adaptif terhadap Perubahan Industri',
            'paragraphs' => [
                'Assalamu\'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Portal ini hadir sebagai pintu informasi kampus, layanan akademik, serta jembatan kolaborasi antara sivitas akademika dan mitra industri.',
                'Kami berkomitmen menghadirkan pendidikan vokasi yang berorientasi pada kompetensi kerja, penguasaan teknologi terapan, dan karakter profesional. Melalui kemitraan industri, program magang bersertifikat, serta pembelajaran berbasis proyek, mahasiswa dibimbing menjadi lulusan yang siap kerja dan berdaya saing.',
                'Terima kasih atas kepercayaan dan dukungan seluruh pihak. Mari bersama membangun ekosistem pendidikan vokasi yang berdampak nyata bagi masyarakat dan pembangunan daerah.',
            ],
            'signature' => 'Direktur Politeknik Negeri Banjarmasin',
            'institution' => 'Politeknik Negeri Banjarmasin',
        ];
    }

    protected function studyPrograms(): array
    {
        return [
            [
                'slug' => 'd4-teknik-informatika',
                'name' => 'D4 Teknik Informatika',
                'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Kurikulum vokasi berbasis proyek industri, rekayasa perangkat lunak, dan komputasi awan.',
                'description' => 'Program Studi D4 Teknik Informatika menyiapkan tenaga profesional terapan di bidang rekayasa perangkat lunak, pengelolaan infrastruktur jaringan, komputasi awan, serta keamanan sistem informasi. Pembelajaran memadukan teori terapan dan proyek industri nyata.',
                'courses' => [
                    'Rekayasa Perangkat Lunak',
                    'Komputasi Awan dan Infrastruktur',
                    'Kecerdasan Artifisial Terapan',
                    'Keamanan Sistem Informasi',
                ],
                'careers' => [
                    'Software Engineer',
                    'Cloud & DevOps Engineer',
                    'System Analyst',
                    'IT Security Officer',
                ],
                'icon' => 'computer',
                'icon_tone' => 'primary',
            ],
            [
                'slug' => 'd4-sistem-informasi-kota-cerdas',
                'name' => 'D4 Sistem Informasi Kota Cerdas',
                'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Integrasi teknologi informasi dan tata kelola layanan publik untuk pembangunan kota cerdas.',
                'description' => 'Program Studi D4 Sistem Informasi Kota Cerdas membekali mahasiswa dengan kompetensi perancangan sistem informasi, analisis data perkotaan, dan pengembangan layanan digital bagi pemerintah daerah serta industri.',
                'courses' => [
                    'Tata Kelola Data Perkotaan',
                    'Analitik Bisnis dan Visualisasi Data',
                    'Internet of Things untuk Layanan Publik',
                    'Manajemen Proyek Digital',
                ],
                'careers' => [
                    'Business Analyst',
                    'Data Analyst',
                    'Smart City Solution Consultant',
                    'Product Owner',
                ],
                'icon' => 'location_city',
                'icon_tone' => 'secondary',
            ],
            [
                'slug' => 'd4-teknik-listrik',
                'name' => 'D4 Teknik Listrik',
                'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Penguasaan instalasi tenaga listrik, otomasi industri, dan energi terbarukan.',
                'description' => 'Program Studi D4 Teknik Listrik mendidik mahasiswa menjadi teknisi dan engineer terapan yang mampu merancang, mengoperasikan, serta memelihara sistem kelistrikan industri dan pembangkit energi terbarukan.',
                'courses' => [
                    'Instalasi Tenaga Listrik',
                    'Otomasi Industri dan PLC',
                    'Pembangkitan Energi Terbarukan',
                    'Proteksi Sistem Tenaga',
                ],
                'careers' => [
                    'Electrical Engineer',
                    'Automation Technician',
                    'Power System Operator',
                    'Renewable Energy Technician',
                ],
                'icon' => 'bolt',
                'icon_tone' => 'secondary',
            ],
            [
                'slug' => 'd4-teknik-sipil',
                'name' => 'D4 Teknik Sipil',
                'degree' => 'D4',
                'department' => 'Teknik Sipil & Kebumian',
                'accreditation' => 'Unggul',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Fokus pada konstruksi jalan, jembatan, bangunan gedung, dan teknologi geomatika.',
                'description' => 'Program Studi D4 Teknik Sipil mempersiapkan lulusan yang kompeten dalam perencanaan, pelaksanaan, dan pengawasan proyek konstruksi dengan dukungan teknologi pemodelan informasi bangunan serta survei geomatika.',
                'courses' => [
                    'Perencanaan Struktur Bangunan',
                    'Manajemen Konstruksi',
                    'Jalan dan Jembatan',
                    'Survei dan Pemetaan Geomatika',
                ],
                'careers' => [
                    'Site Engineer',
                    'Quantity Surveyor',
                    'Construction Supervisor',
                    'Geomatics Surveyor',
                ],
                'icon' => 'engineering',
                'icon_tone' => 'primary',
            ],
            [
                'slug' => 'd4-teknik-mesin',
                'name' => 'D4 Teknik Mesin',
                'degree' => 'D4',
                'department' => 'Teknik Mesin',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Menyiapkan tenaga ahli alat berat, manufaktur permesinan, dan teknologi otomotif modern.',
                'description' => 'Program Studi D4 Teknik Mesin berfokus pada desain dan perawatan mesin industri, teknologi manufaktur presisi, alat berat, serta kendaraan modern berbasis standar kompetensi industri.',
                'courses' => [
                    'CAD/CAM dan Manufaktur Presisi',
                    'Perawatan Alat Berat',
                    'Teknologi Otomotif Modern',
                    'Mekanika Kekuatan Material',
                ],
                'careers' => [
                    'Mechanical Engineer',
                    'Maintenance Planner',
                    'CAD/CAM Designer',
                    'Heavy Equipment Supervisor',
                ],
                'icon' => 'precision_manufacturing',
                'icon_tone' => 'primary',
            ],
            [
                'slug' => 'd4-akuntansi',
                'name' => 'D4 Akuntansi',
                'degree' => 'D4',
                'department' => 'Akuntansi',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Keahlian akuntansi keuangan terapan, komputerisasi akuntansi, perpajakan, dan audit sektor publik.',
                'description' => 'Program Studi D4 Akuntansi membekali mahasiswa dengan keterampilan penyusunan laporan keuangan, perpajakan, audit, serta analisis keuangan berbasis aplikasi akuntansi modern.',
                'courses' => [
                    'Akuntansi Keuangan Menengah dan Lanjut',
                    'Perpajakan Terapan',
                    'Auditing dan Asurans',
                    'Analisis Laporan Keuangan',
                ],
                'careers' => [
                    'Accountant',
                    'Tax Consultant',
                    'Internal Auditor',
                    'Finance Analyst',
                ],
                'icon' => 'account_balance',
                'icon_tone' => 'secondary',
            ],
            [
                'slug' => 'd4-administrasi-bisnis',
                'name' => 'D4 Administrasi Bisnis',
                'degree' => 'D4',
                'department' => 'Administrasi Bisnis',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'credits' => '144 SKS',
                'summary' => 'Pengelolaan manajemen bisnis digital, kesekretariatan eksekutif, dan tata kelola perkantoran modern.',
                'description' => 'Program Studi D4 Administrasi Bisnis menyiapkan tenaga profesional yang mahir mengelola operasi bisnis, komunikasi korporat, serta transformasi proses perkantoran berbasis teknologi digital.',
                'courses' => [
                    'Manajemen Operasi Bisnis',
                    'Komunikasi Bisnis dan Korporat',
                    'Bisnis Digital dan E-Commerce',
                    'Tata Kelola Arsip Elektronik',
                ],
                'careers' => [
                    'Business Development Officer',
                    'Executive Secretary',
                    'Operations Administrator',
                    'Digital Marketing Specialist',
                ],
                'icon' => 'business_center',
                'icon_tone' => 'primary',
            ],
            [
                'slug' => 'd3-teknik-elektronika',
                'name' => 'D3 Teknik Elektronika',
                'degree' => 'D3',
                'department' => 'Teknik Elektro & Informatika',
                'accreditation' => 'Baik Sekali',
                'duration' => '6 Semester',
                'credits' => '114 SKS',
                'summary' => 'Kompetensi perancangan, perakitan, dan perawatan sistem elektronika serta instrumentasi industri.',
                'description' => 'Program Studi D3 Teknik Elektronika menekankan keterampilan praktis dalam perakitan dan pemeliharaan perangkat elektronika, sistem kendali mikro, serta instrumentasi industri.',
                'courses' => [
                    'Elektronika Analog dan Digital',
                    'Mikrokontroler dan Embedded System',
                    'Instrumentasi Industri',
                    'Perawatan Perangkat Elektronika',
                ],
                'careers' => [
                    'Electronics Technician',
                    'Instrumentation Technician',
                    'Embedded System Technician',
                ],
                'icon' => 'memory',
                'icon_tone' => 'secondary',
            ],
        ];
    }

    protected function facilities(): array
    {
        return [
            [
                'name' => 'Laboratorium Otomasi Industri & IoT',
                'category' => 'Laboratorium',
                'description' => 'Ruang praktik PLC, robotika, sensor, dan sistem kendali terhubung IoT untuk proyek terapan mahasiswa rekayasa.',
                'capacity' => '30 mahasiswa per sesi',
                'location' => 'Gedung Teknik Elektro',
                'icon' => 'precision_manufacturing',
                'image' => asset('images/lab_vokasi_industri.jpg'),
                'image_alt' => 'Laboratorium vokasi industri Poliban',
            ],
            [
                'name' => 'Perpustakaan Terpadu',
                'category' => 'Sumber Belajar',
                'description' => 'Koleksi buku teknik, bisnis, jurnal nasional, dan ruang baca digital yang mendukung pembelajaran mandiri.',
                'capacity' => '120 kursi baca',
                'location' => 'Gedung Perpustakaan',
                'icon' => 'menu_book',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'name' => 'Teaching Factory & Workshop',
                'category' => 'Praktik Kerja',
                'description' => 'Bengkel kerja dan lini produksi mini untuk simulasi proyek industri nyata bersama mitra.',
                'capacity' => '40 mahasiswa per sesi',
                'location' => 'Gedung Workshop Terpadu',
                'icon' => 'factory',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'name' => 'Laboratorium Komputer & Cloud',
                'category' => 'Laboratorium',
                'description' => 'Fasilitas komputer berjaringan dengan perangkat lunak pengembangan, basis data, dan simulasi jaringan.',
                'capacity' => '36 mahasiswa per sesi',
                'location' => 'Gedung Teknik Informatika',
                'icon' => 'computer',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'name' => 'Gedung Serbaguna & Auditorium',
                'category' => 'Kegiatan Kampus',
                'description' => 'Ruang utama untuk seminar nasional, wisuda, kuliah umum industri, dan kegiatan kemahasiswaan.',
                'capacity' => '500 tamu',
                'location' => 'Gedung Serbaguna',
                'icon' => 'account_balance',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'name' => 'Klinik Kampus & Konseling',
                'category' => 'Layanan Mahasiswa',
                'description' => 'Layanan kesehatan dasar dan pendampingan konseling bagi mahasiswa serta sivitas akademika.',
                'capacity' => 'Layanan harian',
                'location' => 'Gedung Layanan Mahasiswa',
                'icon' => 'health_and_safety',
                'image' => null,
                'image_alt' => null,
            ],
        ];
    }

    protected function newsItems(): array
    {
        return [
            [
                'slug' => 'poliban-resmikan-laboratorium-otomasi-industri-berbasis-iot',
                'title' => 'Poliban Resmikan Laboratorium Otomasi Industri Berbasis IoT',
                'category' => 'Akademik',
                'published_at' => '22 Desember 2026',
                'published_iso' => '2026-12-22',
                'excerpt' => 'Fasilitas baru untuk mendukung riset terapan mahasiswa Teknik Elektro dan Informatika.',
                'content' => [
                    'Politeknik Negeri Banjarmasin meresmikan Laboratorium Otomasi Industri berbasis Internet of Things (IoT) yang dirancang untuk memperkuat kompetensi mahasiswa bidang kendali industri, sensor, dan integrasi sistem cerdas.',
                    'Laboratorium ini dilengkapi modul programmable logic controller (PLC), lini produksi mini, serta perangkat pemantauan jarak jauh yang dapat digunakan dalam proyek kolaboratif bersama mitra industri.',
                    'Kepala laboratorium menyampaikan bahwa pemanfaatan fasilitas akan diintegrasikan ke dalam mata kuliah praktik dan proyek akhir mahasiswa agar lulusan memiliki pengalaman kerja sesuai standar industri.',
                ],
                'author' => 'Humas Poliban',
                'image' => asset('images/lab_vokasi_industri.jpg'),
                'image_alt' => 'Laboratorium vokasi industri Politeknik Negeri Banjarmasin',
            ],
            [
                'slug' => 'tim-robotik-poliban-raih-juara-harapan-kontes-vokasi-nasional',
                'title' => 'Tim Robotik Poliban Raih Juara Harapan Kontes Vokasi Nasional',
                'category' => 'Kemahasiswaan',
                'published_at' => '18 Desember 2026',
                'published_iso' => '2026-12-18',
                'excerpt' => 'Inovasi robot inspeksi pipa industri berhasil menyisihkan 42 politeknik se-Indonesia.',
                'content' => [
                    'Tim robotik mahasiswa Politeknik Negeri Banjarmasin berhasil meraih juara harapan pada Kontes Vokasi Nasional 2026 melalui karya robot inspeksi pipa industri berbasis sensor visual.',
                    'Robot tersebut dirancang untuk memeriksa kebocoran dan korosi pada pipa di ruang terbatas sehingga meningkatkan keselamatan kerja dan efisiensi pemeliharaan.',
                    'Pencapaian ini merupakan hasil pembinaan berkelanjutan di laboratorium robotika serta dukungan mitra industri melalui penyediaan studi kasus nyata.',
                ],
                'author' => 'Humas Poliban',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'jadwal-registrasi-ulang-dan-pengisian-krs-semester-genap',
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap',
                'category' => 'Pengumuman',
                'published_at' => '14 Desember 2026',
                'published_iso' => '2026-12-14',
                'excerpt' => 'Mahasiswa aktif diimbau memeriksa status UKT melalui Dashboard Akademik sebelum 10 Januari 2027.',
                'content' => [
                    'Direktorat Akademik Politeknik Negeri Banjarmasin mengumumkan jadwal registrasi ulang dan pengisian Kartu Rencana Studi (KRS) semester genap tahun akademik 2026/2027.',
                    'Mahasiswa aktif diimbau memeriksa status pembayaran UKT melalui Dashboard Akademik dan menyelesaikan pengisian KRS sesuai batas waktu yang ditetapkan program studi masing-masing.',
                    'Keterlambatan registrasi dapat memengaruhi akses layanan akademik dan presensi perkuliahan. Mahasiswa yang mengalami kendala dapat menghubungi bagian akademik melalui kanal layanan resmi kampus.',
                ],
                'author' => 'Bagian Akademik',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'poliban-perluas-kemitraan-magang-dengan-lima-mitra-industri-energi',
                'title' => 'Poliban Perluas Kemitraan Magang dengan Lima Mitra Industri Energi',
                'category' => 'Kerja Sama',
                'published_at' => '10 Desember 2026',
                'published_iso' => '2026-12-10',
                'excerpt' => 'Penandatanganan kerja sama membuka lebih banyak kesempatan magang bersertifikat bagi mahasiswa vokasi.',
                'content' => [
                    'Politeknik Negeri Banjarmasin menandatangani perjanjian kerja sama dengan lima mitra industri di sektor energi dan ketenagalistrikan untuk penyelenggaraan program magang bersertifikat.',
                    'Kerja sama mencakup penyediaan kuota magang, pembimbing lapangan, serta penyelarasan kompetensi lulusan dengan kebutuhan teknis perusahaan.',
                    'Mahasiswa dari program studi Teknik Listrik, Teknik Mesin, dan Teknik Informatika berkesempatan mendaftar melalui katalog lowongan magang pada portal resmi Poliban.',
                ],
                'author' => 'Humas Poliban',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'mahasiswa-akuntansi-raih-juara-lomba-analisis-laporan-keuangan',
                'title' => 'Mahasiswa Akuntansi Raih Juara Lomba Analisis Laporan Keuangan',
                'category' => 'Prestasi',
                'published_at' => '5 Desember 2026',
                'published_iso' => '2026-12-05',
                'excerpt' => 'Tim mahasiswa D4 Akuntansi unggul dalam analisis rasio dan rekomendasi strategi keuangan perusahaan.',
                'content' => [
                    'Tim mahasiswa Program Studi D4 Akuntansi Politeknik Negeri Banjarmasin meraih juara pada kompetisi analisis laporan keuangan tingkat regional.',
                    'Dalam kompetisi tersebut, tim mempresentasikan analisis rasio keuangan, penilaian risiko, serta rekomendasi strategi pengelolaan modal kerja berdasarkan studi kasus perusahaan manufaktur.',
                    'Prestasi ini menunjukkan kesiapan mahasiswa menghadapi tantangan profesi akuntansi dan keuangan yang menuntut ketelitian serta kemampuan komunikasi bisnis.',
                ],
                'author' => 'Humas Poliban',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'workshop-kurikulum-berbasis-proyek-digelar-di-kampus',
                'title' => 'Workshop Kurikulum Berbasis Proyek Digelar di Kampus',
                'category' => 'Akademik',
                'published_at' => '1 Desember 2026',
                'published_iso' => '2026-12-01',
                'excerpt' => 'Dosen dan perwakilan industri menyelaraskan capaian pembelajaran berbasis kebutuhan dunia kerja.',
                'content' => [
                    'Politeknik Negeri Banjarmasin menyelenggarakan workshop penyelarasan kurikulum berbasis proyek bersama dosen dan perwakilan mitra industri.',
                    'Kegiatan ini membahas pemetaan capaian pembelajaran, metode asesmen, serta penyusunan proyek nyata yang relevan dengan kebutuhan perusahaan.',
                    'Hasil workshop akan menjadi dasar pembaruan rencana pembelajaran semester dan penguatan program magang bersertifikat.',
                ],
                'author' => 'Humas Poliban',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'pembukaan-pendaftaran-program-magang-bersertifikat-2027',
                'title' => 'Pembukaan Pendaftaran Program Magang Bersertifikat 2027',
                'category' => 'Pengumuman',
                'published_at' => '25 November 2026',
                'published_iso' => '2026-11-25',
                'excerpt' => 'Mahasiswa aktif D3 dan D4 dapat mendaftar melalui katalog lowongan magang sesuai ketentuan.',
                'content' => [
                    'Program Magang Bersertifikat Politeknik Negeri Banjarmasin tahun 2027 resmi dibuka. Mahasiswa aktif D3 dan D4 dapat memilih lowongan dari mitra industri yang tersedia di portal.',
                    'Setiap lowongan mencantumkan posisi, persyaratan, kuota, lokasi, durasi, serta batas pendaftaran. Pastikan mahasiswa melamar melalui kanal resmi yang tercantum pada detail lowongan.',
                    'Persiapan yang disarankan meliputi pembaruan CV, portofolio proyek, serta pemahaman dasar K3 dan etika profesi di lingkungan kerja industri.',
                ],
                'author' => 'Pusat Karier Poliban',
                'image' => null,
                'image_alt' => null,
            ],
            [
                'slug' => 'penandatanganan-mou-teaching-factory-teknik-mesin',
                'title' => 'Penandatanganan MoU Teaching Factory Teknik Mesin',
                'category' => 'Kerja Sama',
                'published_at' => '20 November 2026',
                'published_iso' => '2026-11-20',
                'excerpt' => 'Kolaborasi produksi dan pelatihan manufaktur presisi bersama mitra industri di Banjarmasin.',
                'content' => [
                    'Politeknik Negeri Banjarmasin menandatangani nota kesepahaman pengembangan Teaching Factory bidang manufaktur presisi bersama mitra industri di Banjarmasin.',
                    'Kerja sama mencakup penggunaan bersama fasilitas bengkel, pelatihan operator CNC, serta penugasan proyek produksi yang dikerjakan mahasiswa bersama instruktur industri.',
                    'Program ini diharapkan memperkuat budaya mutu, kedisiplinan kerja, dan kesiapan mahasiswa memasuki dunia industri manufaktur.',
                ],
                'author' => 'Humas Poliban',
                'image' => asset('images/lab_vokasi_industri.jpg'),
                'image_alt' => 'Kegiatan praktik di laboratorium vokasi industri',
            ],
        ];
    }

    protected function announcements(): array
    {
        return [
            [
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap',
                'date' => '14 Desember 2026',
                'date_iso' => '2026-12-14',
                'category' => 'Akademik',
                'excerpt' => 'Batas pengisian KRS dan verifikasi UKT adalah 10 Januari 2027 melalui Dashboard Akademik.',
                'icon' => 'event_note',
            ],
            [
                'title' => 'Pembukaan Pendaftaran Magang Bersertifikat 2027',
                'date' => '25 November 2026',
                'date_iso' => '2026-11-25',
                'category' => 'Karier',
                'excerpt' => 'Lihat daftar mitra industri dan lowongan aktif pada menu Magang di portal resmi.',
                'icon' => 'work',
            ],
            [
                'title' => 'Layanan Konsultasi Karier & Penyusunan CV',
                'date' => '18 November 2026',
                'date_iso' => '2026-11-18',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Sesi konsultasi tersedia setiap Selasa dan Kamis di Pusat Karier Poliban.',
                'icon' => 'support_agent',
            ],
        ];
    }

    protected function partners(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'PT Energi Nusantara Kalsel',
                'slug' => 'pt-energi-nusantara-kalsel',
                'industry' => 'Energi & Ketenagalistrikan',
                'website' => 'https://example.test/mitra/energi-nusantara',
                'description' => 'Perusahaan penyedia layanan pembangkitan dan distribusi energi listrik di Kalimantan Selatan yang membuka program magang teknisi dan analis teknik.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'PT Tambang Sejahtera Bersama',
                'slug' => 'pt-tambang-sejahtera-bersama',
                'industry' => 'Pertambangan',
                'website' => 'https://example.test/mitra/tambang-sejahtera',
                'description' => 'Mitra industri pertambangan yang berfokus pada operasi berkelanjutan, keselamatan kerja, dan pengembangan kompetensi teknisi muda.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'PT Digital Solusi Kalimantan',
                'slug' => 'pt-digital-solusi-kalimantan',
                'industry' => 'Teknologi Informasi',
                'website' => 'https://example.test/mitra/digital-solusi',
                'description' => 'Perusahaan pengembangan aplikasi dan transformasi digital yang menyediakan proyek magang bagi mahasiswa informatika dan sistem informasi.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'name' => 'PT Konstruksi Mandiri Banua',
                'slug' => 'pt-konstruksi-mandiri-banua',
                'industry' => 'Konstruksi & Infrastruktur',
                'website' => 'https://example.test/mitra/konstruksi-mandiri',
                'description' => 'Kontraktor infrastruktur yang terlibat dalam proyek jalan, jembatan, dan bangunan gedung bersama lulusan teknik sipil Poliban.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'name' => 'PT Agro Industri Barito',
                'slug' => 'pt-agro-industri-barito',
                'industry' => 'Agroindustri',
                'website' => 'https://example.test/mitra/agro-industri',
                'description' => 'Perusahaan pengolahan hasil pertanian yang membuka kesempatan magang bidang pengendalian mutu dan manajemen produksi.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 6,
                'name' => 'CV Manufaktur Presisi Banjarmasin',
                'slug' => 'cv-manufaktur-presisi-banjarmasin',
                'industry' => 'Manufaktur',
                'website' => 'https://example.test/mitra/manufaktur-presisi',
                'description' => 'Usaha manufaktur komponen mesin dengan layanan CNC dan perakitan presisi yang bermitra dalam program Teaching Factory.',
                'logo' => null,
                'is_active' => true,
            ],
            [
                'id' => 7,
                'name' => 'PT Konsultan Keuangan Banua',
                'slug' => 'pt-konsultan-keuangan-banua',
                'industry' => 'Jasa Keuangan & Akuntansi',
                'website' => 'https://example.test/mitra/konsultan-keuangan',
                'description' => 'Kantor jasa akuntansi dan perpajakan yang mendukung magang mahasiswa akuntansi dalam penyusunan laporan keuangan dan kepatuhan pajak.',
                'logo' => null,
                'is_active' => true,
            ],
        ];
    }

    protected function internships(): array
    {
        $partners = collect($this->partners())->keyBy('slug');

        $items = [
            [
                'id' => 1,
                'partner_slug' => 'pt-energi-nusantara-kalsel',
                'title' => 'Magang Teknisi Pemeliharaan Listrik',
                'slug' => 'magang-teknisi-pemeliharaan-listrik',
                'location' => 'Banjarmasin, Kalimantan Selatan',
                'duration' => '6 Bulan',
                'deadline' => '20 Januari 2027',
                'deadline_iso' => '2027-01-20',
                'quota' => 10,
                'status' => 'aktif',
                'description' => 'Program magang bersertifikat untuk mahasiswa Teknik Listrik dan Teknik Elektro yang ingin mendalami pemeliharaan jaringan distribusi, pengujian peralatan listrik, serta penerapan prosedur keselamatan kerja.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Listrik atau Teknik Elektro',
                    'Memahami dasar K3 kelistrikan',
                    'Bersedia mengikuti jadwal kerja lapangan',
                    'Mampu bekerja dalam tim dan disiplin',
                ],
                'apply_url' => 'https://example.test/karir/energi-nusantara/teknisi-listrik',
            ],
            [
                'id' => 2,
                'partner_slug' => 'pt-digital-solusi-kalimantan',
                'title' => 'Magang Pengembang Aplikasi Web',
                'slug' => 'magang-pengembang-aplikasi-web',
                'location' => 'Banjarmasin (Hybrid)',
                'duration' => '4 Bulan',
                'deadline' => '25 Januari 2027',
                'deadline_iso' => '2027-01-25',
                'quota' => 6,
                'status' => 'aktif',
                'description' => 'Terlibat langsung dalam pengembangan aplikasi web internal dan klien, mulai dari perancangan antarmuka, pengembangan API, hingga pengujian aplikasi bersama tim engineering.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Informatika atau Sistem Informasi',
                    'Menguasai HTML, CSS, JavaScript, dan framework web modern',
                    'Familiar dengan Git dan basis data relasional',
                    'Portofolio proyek menjadi nilai tambah',
                ],
                'apply_url' => 'https://example.test/karir/digital-solusi/web-developer',
            ],
            [
                'id' => 3,
                'partner_slug' => 'pt-konsultan-keuangan-banua',
                'title' => 'Magang Analis Akuntansi & Perpajakan',
                'slug' => 'magang-analis-akuntansi-perpajakan',
                'location' => 'Banjarmasin, Kalimantan Selatan',
                'duration' => '5 Bulan',
                'deadline' => '5 Februari 2027',
                'deadline_iso' => '2027-02-05',
                'quota' => 4,
                'status' => 'aktif',
                'description' => 'Magang untuk mahasiswa akuntansi yang ingin mengasah kemampuan penyusunan laporan keuangan, rekonsiliasi, serta administrasi perpajakan untuk klien UMKM dan perusahaan.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Akuntansi',
                    'Memahami siklus akuntansi dan dasar perpajakan',
                    'Teliti serta terampil menggunakan spreadsheet',
                    'Mampu menjaga kerahasiaan data klien',
                ],
                'apply_url' => 'https://example.test/karir/konsultan-keuangan/analis-akuntansi',
            ],
            [
                'id' => 4,
                'partner_slug' => 'pt-tambang-sejahtera-bersama',
                'title' => 'Magang Keselamatan & Kesehatan Kerja (K3)',
                'slug' => 'magang-keselamatan-kesehatan-kerja',
                'location' => 'Tanah Bumbu, Kalimantan Selatan',
                'duration' => '6 Bulan',
                'deadline' => '10 Februari 2027',
                'deadline_iso' => '2027-02-10',
                'quota' => 8,
                'status' => 'aktif',
                'description' => 'Mendukung tim K3 dalam inspeksi area kerja, pencatatan potensi bahaya, sosialisasi prosedur keselamatan, serta analisis laporan insiden di lingkungan pertambangan.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Sipil, Teknik Mesin, atau Teknik Listrik',
                    'Memiliki pengetahuan dasar K3 pertambangan',
                    'Mampu menyusun laporan observasi lapangan',
                    'Bersedia ditempatkan di lokasi kerja',
                ],
                'apply_url' => 'https://example.test/karir/tambang-sejahtera/magang-k3',
            ],
            [
                'id' => 5,
                'partner_slug' => 'pt-agro-industri-barito',
                'title' => 'Magang Quality Control Agroindustri',
                'slug' => 'magang-quality-control-agroindustri',
                'location' => 'Marabahan, Barito Kuala',
                'duration' => '4 Bulan',
                'deadline' => '12 Februari 2027',
                'deadline_iso' => '2027-02-12',
                'quota' => 6,
                'status' => 'aktif',
                'description' => 'Melakukan pendampingan pengujian mutu bahan baku dan produk olahan, pencatatan hasil inspeksi, serta penerapan standar higienitas di lini produksi.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Kimia, Agroindustri, atau sejenis',
                    'Memahami dasar pengujian mutu pangan/agro',
                    'Teliti dalam pencatatan data pengujian',
                    'Bersedia bekerja di lini produksi',
                ],
                'apply_url' => 'https://example.test/karir/agro-industri/magang-qc',
            ],
            [
                'id' => 6,
                'partner_slug' => 'pt-konstruksi-mandiri-banua',
                'title' => 'Magang Estimator Biaya Konstruksi',
                'slug' => 'magang-estimator-biaya-konstruksi',
                'location' => 'Banjarbaru, Kalimantan Selatan',
                'duration' => '5 Bulan',
                'deadline' => '10 Desember 2026',
                'deadline_iso' => '2026-12-10',
                'quota' => 3,
                'status' => 'ditutup',
                'description' => 'Menyusun estimasi biaya, mengukur volume pekerjaan, dan membantu tim proyek dalam rekapitulasi material untuk proyek infrastruktur daerah.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Sipil',
                    'Terampil membaca gambar kerja dan menghitung volume',
                    'Menguasai spreadsheet dan aplikasi estimasi dasar',
                    'Teliti dan mampu memenuhi tenggat laporan',
                ],
                'apply_url' => 'https://example.test/karir/konstruksi-mandiri/estimator',
            ],
            [
                'id' => 7,
                'partner_slug' => 'cv-manufaktur-presisi-banjarmasin',
                'title' => 'Magang Operator CNC & Desain Manufaktur',
                'slug' => 'magang-operator-cnc-desain-manufaktur',
                'location' => 'Banjarmasin, Kalimantan Selatan',
                'duration' => '6 Bulan',
                'deadline' => '15 Desember 2026',
                'deadline_iso' => '2026-12-15',
                'quota' => 5,
                'status' => 'ditutup',
                'description' => 'Praktik pengoperasian mesin CNC, penyusunan program G-code sederhana, dan desain komponen menggunakan CAD bersama instruktur bengkel.',
                'requirements' => [
                    'Mahasiswa aktif D3/D4 Teknik Mesin',
                    'Memahami gambar teknik dan dasar CAD/CAM',
                    'Mematuhi prosedur keselamatan bengkel',
                    'Mampu bekerja presisi dan teliti',
                ],
                'apply_url' => 'https://example.test/karir/manufaktur-presisi/operator-cnc',
            ],
        ];

        return array_map(function (array $item) use ($partners) {
            $partner = $partners->get($item['partner_slug']);

            return [
                'id' => $item['id'],
                'title' => $item['title'],
                'slug' => $item['slug'],
                'location' => $item['location'],
                'duration' => $item['duration'],
                'deadline' => $item['deadline'],
                'deadline_iso' => $item['deadline_iso'],
                'quota' => $item['quota'],
                'status' => $item['status'],
                'description' => $item['description'],
                'requirements' => $item['requirements'],
                'apply_url' => $item['apply_url'],
                'partner' => $partner,
            ];
        }, $items);
    }

    protected function testimonials(): array
    {
        return [
            [
                'name' => 'Nadia Salsabila',
                'program' => 'Alumni D4 Teknik Informatika 2024',
                'role' => 'Software Engineer, PT Digital Solusi Kalimantan',
                'quote' => 'Proyek industri dan pembinaan dosen membuat saya percaya diri memasuki dunia kerja. Pengalaman magang di Poliban sangat relevan dengan pekerjaan saya sekarang.',
                'photo' => asset('images/avatar_mahasiswa.jpg'),
                'initials' => 'NS',
            ],
            [
                'name' => 'Muhammad Rizky Pratama',
                'program' => 'Alumni D4 Teknik Listrik 2023',
                'role' => 'Automation Technician, PT Energi Nusantara Kalsel',
                'quote' => 'Praktik di laboratorium otomasi dan sertifikasi kompetensi membuka jalan karier di sektor energi. Saya belajar disiplin kerja dan keselamatan sejak di kampus.',
                'photo' => null,
                'initials' => 'MR',
            ],
            [
                'name' => 'Dewi Lestari',
                'program' => 'Alumni D4 Akuntansi 2024',
                'role' => 'Tax Consultant, PT Konsultan Keuangan Banua',
                'quote' => 'Kasus nyata di kelas dan program magang membuat saya terbiasa menganalisis laporan keuangan serta berkomunikasi dengan klien secara profesional.',
                'photo' => null,
                'initials' => 'DL',
            ],
        ];
    }

    protected function profileData(): array
    {
        return [
            'vision' => 'Menjadi perguruan tinggi vokasi unggul yang menghasilkan lulusan kompeten, berdaya saing global, berjiwa wirausaha, dan berkomitmen pada pembangunan berkelanjutan.',
            'missions' => [
                'Menyelenggarakan pendidikan vokasi berbasis kompetensi dan proyek industri yang selaras dengan kebutuhan dunia kerja.',
                'Mengembangkan penelitian terapan dan inovasi yang memberikan solusi bagi masyarakat serta mitra industri.',
                'Melaksanakan pengabdian kepada masyarakat untuk meningkatkan kesejahteraan dan kemandirian daerah.',
                'Membangun kemitraan strategis dengan industri, pemerintah, dan perguruan tinggi dalam dan luar negeri.',
                'Menguatkan tata kelola institusi yang transparan, akuntabel, dan berorientasi pada mutu.',
            ],
            'overview' => [
                'Politeknik Negeri Banjarmasin merupakan perguruan tinggi vokasi negeri di Kalimantan Selatan yang berfokus pada pendidikan terapan di bidang rekayasa dan tata niaga. Pembelajaran dirancang dengan porsi praktik yang besar dan melibatkan mitra industri secara aktif.',
                'Melalui lima jurusan dan program studi jenjang D3 serta D4 terapan, Poliban menyiapkan lulusan yang menguasai kompetensi teknis, berkarakter profesional, serta mampu beradaptasi dengan perkembangan teknologi dan kebutuhan industri.',
                'Ekosistem pembelajaran didukung laboratorium terapan, Teaching Factory, sertifikasi kompetensi, dan jaringan mitra industri yang membuka kesempatan magang serta penyerapan lulusan.',
            ],
            'quickFacts' => [
                ['label' => 'Nama Institusi', 'value' => 'Politeknik Negeri Banjarmasin'],
                ['label' => 'Alamat', 'value' => 'Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin 70123'],
                ['label' => 'Jenjang Program', 'value' => 'D3 dan D4 Terapan'],
                ['label' => 'Fokus Institusi', 'value' => 'Pendidikan Vokasi & Kemitraan Industri'],
            ],
        ];
    }
}
