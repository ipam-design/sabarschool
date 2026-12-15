<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Header navigation
    |--------------------------------------------------------------------------
    |
    | Hybrid navigation: every entry renders per the pattern named in
    | `pattern`. On desktop the panel is anchored under the sticky header
    | (never pushing the page); on mobile all entries collapse into one
    | off-canvas drawer with exclusive accordions.
    |
    | Entry shape:
    |   label    string      visible label
    |   path     string|null direct link target (null = button only)
    |   group    bool        true = top-level section (mega/accordion)
    |   pattern  string      mega | mega-tabbed | dropdown-2col | dropdown
    |   hub      array       optional landing link shown on top of the panel
    |   route    array       alternative to path: [route name, params] resolved by url()
    |   columns  array       list of { title, links: [{ label, path }] }
    |
    */

    'nav' => [

        [
            'label' => 'Beranda',
            'path' => '/',
        ],

        [
            'label' => 'Mengenal SABar',
            'path' => '/mengenal',
            'group' => true,
            'pattern' => 'mega',
            'hub' => ['label' => 'Mulai dari Selamat Datang', 'path' => '/mengenal/selamat-datang'],
            'columns' => [
                [
                    'title' => 'Perkenalan',
                    'links' => [
                        ['label' => 'Mengenal SABar', 'path' => '/mengenal'],
                        ['label' => 'Selamat Datang', 'path' => '/mengenal/selamat-datang'],
                        ['label' => 'Sekilas SABar', 'path' => '/mengenal/satu-pandangan'],
                    ],
                ],
                [
                    'title' => 'Sekolah Alam',
                    'links' => [
                        ['label' => 'Apa Itu Sekolah Alam?', 'path' => '/mengenal/apa-itu-sekolah-alam'],
                        ['label' => 'Mengapa Sekolah Alam?', 'path' => '/mengenal/mengapa-sekolah-alam'],
                    ],
                ],
                [
                    'title' => 'Perjalanan & Identitas',
                    'links' => [
                        ['label' => 'Sejarah SABar', 'path' => '/mengenal/perjalanan'],
                        ['label' => 'SABar Hari Ini', 'path' => '/mengenal/sabar-hari-ini'],
                        ['label' => 'Visi, Misi & Nilai', 'path' => '/mengenal/visi-misi-nilai'],
                    ],
                ],
                [
                    'title' => 'Kelembagaan',
                    'links' => [
                        ['label' => 'Yayasan & Pengelolaan', 'path' => '/mengenal/yayasan'],
                        ['label' => 'Legalitas & Akreditasi', 'path' => '/mengenal/legalitas'],
                        ['label' => 'SABar dalam Angka', 'path' => '/mengenal/dalam-angka'],
                        ['label' => 'Profil Lulusan', 'path' => '/lulusan'],
                    ],
                ],
            ],
        ],

        [
            'label' => 'Cara Belajar',
            'path' => '/cara-belajar/merawat-fitrah',
            'group' => true,
            'pattern' => 'mega',
            'hub' => ['label' => 'Ringkasan Cara Belajar', 'path' => '/cara-belajar/merawat-fitrah'],
            'columns' => [
                [
                    'title' => 'Pendekatan Utama',
                    'links' => [
                        ['label' => 'Merawat Fitrah', 'path' => '/cara-belajar/merawat-fitrah'],
                        ['label' => 'Setiap Anak Berbeda', 'path' => '/cara-belajar/setiap-anak-berbeda'],
                        ['label' => 'Wellbeing School', 'path' => '/cara-belajar/wellbeing-school'],
                        ['label' => 'Discover the Great in You', 'path' => '/cara-belajar/discover-the-great-in-you'],
                    ],
                ],
                [
                    'title' => 'Keseharian',
                    'links' => [
                        ['label' => 'Sehari Bersama Sobat SABar', 'path' => '/cara-belajar/sehari-bersama-sobat-sabar'],
                        ['label' => 'Pagi Dimulai dengan Adab', 'path' => '/cara-belajar/pagi-dimulai-dengan-adab'],
                        ['label' => 'Tidak Selalu di Balik Meja', 'path' => '/cara-belajar/tidak-selalu-di-balik-meja'],
                        ['label' => 'Belajar dengan Tangan', 'path' => '/cara-belajar/belajar-dengan-tangan'],
                        ['label' => 'Berkebun', 'path' => '/cara-belajar/berkebun'],
                        ['label' => 'Bermain Peran', 'path' => '/cara-belajar/bermain-peran'],
                    ],
                ],
                [
                    'title' => 'Kemandirian',
                    'links' => [
                        ['label' => 'Mengurus Diri Sendiri', 'path' => '/cara-belajar/mengurus-diri-sendiri'],
                        ['label' => 'Piring Tidak Hilang Sendiri', 'path' => '/cara-belajar/piring-tidak-hilang-sendiri'],
                    ],
                ],
                [
                    'title' => 'Penilaian',
                    'links' => [
                        ['label' => 'Lebih dari Nilai Rapor', 'path' => '/cara-belajar/bukan-hanya-nilai-rapor'],
                    ],
                ],
            ],
        ],

        [
            'label' => 'Kurikulum',
            'path' => '/kurikulum/empat-pilar',
            'group' => true,
            'pattern' => 'mega',
            'hub' => ['label' => 'Empat Pilar Sekolah Alam', 'path' => '/kurikulum/empat-pilar'],
            'columns' => [
                [
                    'title' => 'Empat Pilar',
                    'links' => [
                        ['label' => 'Empat Pilar Sekolah Alam', 'path' => '/kurikulum/empat-pilar'],
                        ['label' => 'Pilar Akhlak', 'path' => '/kurikulum/pilar-akhlak'],
                        ['label' => 'Pilar Logika', 'path' => '/kurikulum/pilar-logika'],
                        ['label' => 'Pilar Leadership', 'path' => '/kurikulum/pilar-leadership'],
                        ['label' => 'Pilar Bisnis', 'path' => '/kurikulum/pilar-bisnis'],
                        ['label' => 'Akhlak sebagai Pijakan', 'path' => '/kurikulum/akhlak-sebagai-pijakan'],
                    ],
                ],
                [
                    'title' => "Al-Qur'an",
                    'links' => [
                        ['label' => "Bertumbuh Bersama Al-Qur'an", 'path' => '/kurikulum/bertumbuh-bersama-al-quran'],
                        ['label' => 'Tidak Hanya Menghafal', 'path' => '/kurikulum/tidak-hanya-menghafal'],
                        ['label' => "Target Qur'ani", 'path' => '/kurikulum/target-qurani'],
                    ],
                ],
                [
                    'title' => 'Penilaian',
                    'links' => [
                        ['label' => 'Penilaian Tanpa Ranking', 'path' => '/kurikulum/penilaian-dan-progress-report'],
                    ],
                    'note' => ['label' => 'Profil Lulusan', 'path' => '/lulusan'],
                ],
            ],
        ],

        [
            'label' => 'Program',
            'path' => '/program/alam-laboratorium',
            'group' => true,
            'pattern' => 'mega-tabbed',
            'hub' => ['label' => 'Lihat Semua Program', 'route' => ['articles.index', ['type' => 'Program']]],
            'tabs' => [
                [
                    'title' => 'Alam & Petualangan',
                    'links' => [
                        ['label' => 'Laboratorium Alam', 'path' => '/program/alam-laboratorium'],
                        ['label' => 'Outbound', 'path' => '/program/outbound'],
                        ['label' => 'Camping & Sekolah Malam', 'path' => '/program/camping-dan-sekolah-malam'],
                        ['label' => 'Trekking, Mountaineering & Survival', 'path' => '/program/trekking-mountaineering-survival'],
                        ['label' => 'Outing, Live-in & Backpacker', 'path' => '/program/outing-live-in-backpacker'],
                        ['label' => 'Belajar dari Masyarakat', 'path' => '/program/belajar-dari-masyarakat'],
                        ['label' => 'Melampaui Batas Sekolah', 'path' => '/program/melampaui-batas-sekolah'],
                    ],
                ],
                [
                    'title' => 'Life Skill',
                    'links' => [
                        ['label' => 'Mengapa Life Skill?', 'path' => '/program/life-skill'],
                        ['label' => 'Mulai dari Hal Kecil', 'path' => '/program/kemandirian-hal-kecil'],
                        ['label' => 'Memasak, Mencuci, Berkebun', 'path' => '/program/memasak-mencuci-berkebun'],
                        ['label' => 'Life Skill per Usia', 'path' => '/program/life-skill-bertumbuh'],
                        ['label' => 'Dari Dibantu Jadi Bisa', 'path' => '/program/dari-dibantu-menjadi-bisa'],
                    ],
                ],
                [
                    'title' => 'Minat & Bakat',
                    'links' => [
                        ['label' => 'Setiap Anak Hebat', 'path' => '/program/minat-bakat'],
                        ['label' => 'Capturing Talent', 'path' => '/program/capturing-talent'],
                        ['label' => 'Learn to Maestro', 'path' => '/program/learn-to-maestro'],
                        ['label' => 'Project & Portofolio', 'path' => '/program/project-dan-portfolio'],
                        ['label' => 'Magang', 'path' => '/program/magang'],
                    ],
                ],
                [
                    'title' => 'Bisnis',
                    'links' => [
                        ['label' => 'Market Day', 'path' => '/program/market-day'],
                        ['label' => 'Membuat, Menawarkan, Bertanggung Jawab', 'path' => '/program/membuat-menawarkan-bertanggung-jawab'],
                        ['label' => 'Entrepreneurship', 'path' => '/program/entrepreneurship'],
                    ],
                ],
                [
                    'title' => 'Bahasa & Budaya',
                    'links' => [
                        ['label' => 'Sabtu Berbahasa Inggris', 'path' => '/program/bahasa-inggris'],
                        ['label' => 'English Club', 'path' => '/english-club-project'],
                        ['label' => 'Ruang Bersuara', 'path' => '/program/ruang-bersuara'],
                        ['label' => 'Festival Budaya', 'path' => '/program/festival-budaya'],
                        ['label' => 'Festival Talent', 'path' => '/program/festival-talent'],
                        ['label' => 'Satu Tahun Bersama SABar', 'path' => '/program/satu-tahun-bersama-sabar'],
                    ],
                ],
            ],
        ],

        [
            'label' => 'Pendidikan Inklusif',
            'path' => '/inklusi',
            'group' => true,
            'pattern' => 'dropdown-2col',
            'hub' => ['label' => 'Sekolah untuk Semua', 'path' => '/inklusi'],
            'links' => [
                ['label' => 'Sekolah untuk Semua', 'path' => '/inklusi'],
                ['label' => 'Belajar Bersama', 'path' => '/inklusi/belajar-bersama'],
                ['label' => 'SaNGaT SABar', 'path' => '/inklusi/sangat'],
                ['label' => 'Pendidikan & Terapi', 'path' => '/inklusi/pendidikan-dan-terapi'],
                ['label' => 'Unit Kemandirian', 'path' => '/inklusi/unit-kemandirian'],
                ['label' => 'Menuju Kemandirian Bermakna', 'path' => '/inklusi/kemandirian-bermakna'],
            ],
        ],

        [
            'label' => 'Unit & Jenjang',
            'path' => '/unit/tk',
            'group' => true,
            'pattern' => 'dropdown',
            'hub' => ['label' => 'Pilih Jenjang Anak', 'path' => '/unit/tk'],
            'links' => [
                ['label' => 'Play Group & TK', 'path' => '/unit/tk', 'note' => 'Usia 2–6 tahun'],
                ['label' => 'SD Alam Baturraden', 'path' => '/unit/sd', 'note' => 'Kelas 1–6'],
                ['label' => 'Sekolah Menengah', 'path' => '/unit/sekolah-menengah', 'note' => 'Paket B & C'],
                ['label' => 'Sekolah Kemandirian', 'path' => '/unit/sekolah-kemandirian', 'note' => 'Pendampingan individual'],
                ['label' => 'SABar Learning Centre', 'path' => '/unit/sabar-learning-centre', 'note' => 'Cilacap'],
            ],
        ],

        [
            'label' => 'Orang Tua & SPMB',
            'path' => '/spmb/faq',
            'group' => true,
            'pattern' => 'mega',
            'hub' => ['label' => 'Jadwalkan Kunjungan', 'route' => ['spmb.kunjungan']],
            'columns' => [
                [
                    'title' => 'SPMB',
                    'links' => [
                        ['label' => 'Portal PPDB 2026/2027', 'route' => ['ppdb.index']],
                        ['label' => 'Daftar Online PPDB', 'route' => ['ppdb.create']],
                        ['label' => 'Cek Status PPDB', 'route' => ['ppdb.status']],
                        ['label' => 'Biaya Sekolah', 'path' => '/spmb/biaya'],
                        ['label' => 'Tanya Jawab', 'path' => '/spmb/faq'],
                        ['label' => 'Murid Pindahan', 'path' => '/spmb/murid-pindahan'],
                        ['label' => 'Jadwalkan Kunjungan', 'route' => ['spmb.kunjungan']],
                    ],
                ],
                [
                    'title' => 'Peran Orang Tua',
                    'links' => [
                        ['label' => 'Peran Orang Tua', 'path' => '/orang-tua'],
                        ['label' => 'Parent Day', 'path' => '/orang-tua/parent-day'],
                        ['label' => 'Family Day & Camp', 'path' => '/orang-tua/family-day-dan-family-camp'],
                        ['label' => 'Progress Report', 'path' => '/orang-tua/progress-report'],
                        ['label' => 'Sekolah Orang Tua SABar (SOS)', 'path' => '/orang-tua/sekolah-orang-tua'],
                        ['label' => 'Tapake Ramane', 'path' => '/orang-tua/tapake-ramane'],
                    ],
                ],
            ],
        ],

    ],

];
