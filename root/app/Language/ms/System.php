<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => 'Langkau ke kandungan utama',
        'scroll-top'      => 'Kembali ke atas',
        'menu'            => 'Menu',
    ],
    'page'       => [
        'home'             => 'Laman Utama',
        'search'           => 'Hasil Carian',
        'terms-of-service' => 'Terma Perkhidmatan',
        'privacy-policy'   => 'Dasar Privasi',
        'not-found'        => 'Halaman Tidak Ditemui',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => 'Kami tidak dapat menemui halaman itu',
        'text'    => 'Alamatnya mungkin tersalah taip, atau halaman itu mungkin telah dipindahkan atau tidak wujud lagi.',
        'home'    => 'Ke laman utama',
        'search'  => 'Cari kedai',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => 'Cari',
        'label'        => 'Cari kedai',
        'placeholder'  => 'Cari kedai mengikut nama atau apa yang ditawarkan…',
        'title-for'    => 'Hasil untuk “{0}”',
        'prompt'       => 'Cari kedai',
        'prompt-help'  => 'Taip nama kedai, atau apa yang anda cari, seperti “urut Thai”.',
        'none'         => 'Tiada kedai ditemui untuk “{0}”',
        'none-help'    => 'Cuba dengan kurang perkataan, atau perkataan lain yang sama maksudnya.',
        'failed'       => 'Carian tidak berfungsi sekarang. Sila cuba lagi sebentar lagi.',
        'count'        => '{0} kedai ditemui',
        'reviews'      => '({0} ulasan)',
        'adults-only'  => 'Untuk dewasa sahaja',
        'pages'        => 'Halaman hasil',
        'previous'     => 'Halaman sebelumnya',
        'next'         => 'Halaman seterusnya',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => 'OtterNovaMart (OtterNova Marketplace): beli produk, tempah janji temu dan sertai kelas, lawatan serta acara di kedai-kedai bebas di OtterNova.',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, marketplace, beli-belah dalam talian, tempahan dalam talian, janji temu, kelas, lawatan, acara, kedai bebas',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => 'Jalan bandar di antara bangunan kaca yang tinggi',
            'booked'    => 'Pelanggan duduk di sofa di rumah, tersenyum melihat telefon yang memaparkan tempahan kelas yoga yang telah disahkan',
            'arrival'   => 'Pelanggan di kaunter spa Thai menunjukkan telefon dan berkata, “Hai, saya ada tempahan pada pukul 13:00!”',
            'reception' => 'Penyambut tetamu sekolah bahasa Jepun menyerahkan dokumen kepada pelajar yang menggalas beg',
            'friends'   => 'Dua rakan memakai hoodie berwarna-warni melihat komputer riba bersama-sama di kafe',
            'team'      => 'Rakan sekerja bertepuk tangan “high five” di atas meja mesyuarat yang penuh',
            'owners'    => 'Enam orang yang tersenyum berdiri sebaris di pejabat berdinding bata',
        ],
        'hero'             => [
            'eyebrow'    => 'Kedai di OtterNova',
            'title'      => 'Tempah, buat reservasi dan beli-belah di satu tempat.',
            'lead'       => 'OtterNovaMart ialah tempat perniagaan kecil menerima tempahan dan menjual produk mereka. Setiap kedai mempunyai halaman sendiri, harga sendiri dan cara sendiri untuk menghantar barangan kepada anda.',
            'find-order' => 'Cari pesanan saya',
            'for-owners' => 'Ada perniagaan?',
        ],
        'stack'            => [
            'booking'   => 'Tempah masa',
            'easy'      => 'Mudah Digunakan',
            'easy-note' => 'Jejaki tempahan/pembayaran di mana-mana',
        ],
        'what'             => [
            'title'        => 'Apa yang boleh anda lakukan di kedai',
            'lead'         => 'Setiap kedai memilih apa yang ditawarkannya. Kebanyakannya menawarkan satu atau lebih daripada yang berikut.',
            'products'     => [
                'title' => 'Beli produk',
                'text'  => 'Pilih saiz atau warna, tambahkan ke troli dan buat pembayaran. Kedai akan memberitahu cara penghantaran atau tempat untuk mengambilnya.',
            ],
            'appointments' => [
                'title' => 'Tempah janji temu',
                'text'  => 'Lihat masa yang masih kosong di kedai yang anda mahu, bersama orang yang anda mahu, dan tempah satu.',
            ],
            'sessions'     => [
                'title' => 'Sertai sesi',
                'text'  => 'Kelas, lawatan dan acara diadakan pada waktu yang ditetapkan. Pilih tarikh dan dapatkan tempat sebelum penuh.',
            ],
        ],
        'orders'           => [
            'title'   => 'Mencari pesanan?',
            'lead'    => 'Setiap pesanan milik kedai tempat anda membuatnya, jadi cara untuk kembali kepadanya adalah melalui kedai itu.',
            'email'   => [
                'title' => 'Buka e-mel pengesahan anda',
                'text'  => 'E-mel itu mengandungi nombor pesanan anda dan pautan terus ke kedai tempat anda membuat pesanan.',
            ],
            'status'  => [
                'title' => 'Semak status pesanan',
                'text'  => 'Di halaman kedai, pilih “Semak Status Pesanan” di bahagian bawah dan masukkan nombor pesanan anda bersama alamat e-mel atau nombor telefon anda.',
            ],
            'history' => [
                'title' => 'Lihat semua pesanan anda di kedai itu',
                'text'  => 'Pilih “Sejarah Pesanan Saya” dan masukkan alamat e-mel anda. Kami akan menghantar pautan yang membuka setiap pesanan yang anda buat di sana.',
            ],
            'help'    => [
                'title' => 'Tidak jumpa e-mel itu?',
                'text'  => 'Semak folder spam atau promosi anda dahulu. Jika tiada di situ, hubungi kedai: nombor telefon dan alamat e-melnya ada di bahagian bawah setiap halamannya.',
            ],
        ],
        'owners'           => [
            'title' => 'Ada perniagaan?',
            'text'  => 'Letakkan perkhidmatan dan produk anda dalam talian dengan OtterNova.',
            'cta'   => 'Lihat cara ia berfungsi',
            'start' => 'Mula secara percuma',
        ],
    ],
];
