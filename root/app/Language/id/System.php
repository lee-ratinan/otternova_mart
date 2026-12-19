<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => 'Langsung ke konten utama',
        'scroll-top'      => 'Kembali ke atas',
        'menu'            => 'Menu',
    ],
    'page'       => [
        'home'             => 'Beranda',
        'search'           => 'Hasil Pencarian',
        'terms-of-service' => 'Ketentuan Layanan',
        'privacy-policy'   => 'Kebijakan Privasi',
        'not-found'        => 'Halaman Tidak Ditemukan',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => 'Kami tidak dapat menemukan halaman itu',
        'text'    => 'Alamatnya mungkin salah ketik, atau halamannya sudah dipindahkan atau tidak ada lagi.',
        'home'    => 'Ke beranda',
        'search'  => 'Cari toko',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => 'Cari',
        'label'        => 'Cari toko',
        'placeholder'  => 'Cari toko berdasarkan nama atau yang ditawarkan…',
        'title-for'    => 'Hasil untuk “{0}”',
        'prompt'       => 'Cari toko',
        'prompt-help'  => 'Ketik nama toko, atau yang Anda cari, misalnya “pijat Thailand”.',
        'none'         => 'Tidak ada toko untuk “{0}”',
        'none-help'    => 'Coba dengan lebih sedikit kata, atau kata lain yang sama artinya.',
        'failed'       => 'Pencarian sedang tidak berfungsi. Silakan coba lagi sebentar lagi.',
        'count'        => '{0} toko ditemukan',
        'reviews'      => '({0} ulasan)',
        'adults-only'  => 'Khusus dewasa',
        'pages'        => 'Halaman hasil',
        'previous'     => 'Halaman sebelumnya',
        'next'         => 'Halaman berikutnya',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => 'OtterNovaMart (OtterNova Marketplace): beli produk, buat janji temu, dan ikuti kelas, tur, serta acara dari toko-toko independen di OtterNova.',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, marketplace, belanja online, reservasi online, janji temu, kelas, tur, acara, toko independen',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => 'Jalan kota di antara gedung-gedung kaca yang tinggi',
            'booked'    => 'Pelanggan duduk di sofa di rumah, tersenyum melihat ponsel yang menampilkan reservasi kelas yoga yang sudah dikonfirmasi',
            'arrival'   => 'Pelanggan di meja resepsionis spa Thailand menunjukkan ponsel dan berkata, “Hai, saya ada reservasi pukul 13.00!”',
            'reception' => 'Resepsionis sekolah bahasa Jepang menyerahkan dokumen kepada siswa yang membawa ransel',
            'friends'   => 'Dua teman berjaket hoodie warna-warni melihat laptop bersama di kafe',
            'team'      => 'Rekan kerja saling tos di atas meja rapat yang penuh',
            'owners'    => 'Enam orang tersenyum berdiri berdampingan di kantor berdinding bata',
        ],
        'hero'             => [
            'eyebrow'    => 'Toko di OtterNova',
            'title'      => 'Pesan, reservasi, dan belanja di satu tempat.',
            'lead'       => 'OtterNovaMart adalah tempat usaha kecil menerima reservasi dan menjual produk mereka. Setiap toko punya halaman sendiri, harga sendiri, dan caranya sendiri untuk mengantarkan pesanan kepada Anda.',
            'find-order' => 'Cari pesanan saya',
            'for-owners' => 'Punya usaha?',
        ],
        'stack'            => [
            'booking'   => 'Pesan waktu',
            'easy'      => 'Mudah Digunakan',
            'easy-note' => 'Pantau reservasi/pembayaran di mana saja',
        ],
        'what'             => [
            'title'        => 'Yang bisa Anda lakukan di toko',
            'lead'         => 'Setiap toko memilih apa yang ditawarkannya. Sebagian besar menawarkan satu atau lebih dari hal berikut.',
            'products'     => [
                'title' => 'Beli produk',
                'text'  => 'Pilih ukuran atau warna, tambahkan ke keranjang, lalu checkout. Toko akan memberi tahu cara pengiriman atau tempat pengambilannya.',
            ],
            'appointments' => [
                'title' => 'Buat janji temu',
                'text'  => 'Lihat waktu yang masih kosong di toko yang Anda inginkan, dengan orang yang Anda inginkan, lalu pesan.',
            ],
            'sessions'     => [
                'title' => 'Ikuti sesi',
                'text'  => 'Kelas, tur, dan acara berlangsung pada waktu yang sudah ditentukan. Pilih tanggal dan amankan tempat sebelum penuh.',
            ],
        ],
        'orders'           => [
            'title'   => 'Mencari pesanan?',
            'lead'    => 'Setiap pesanan milik toko tempat Anda memesan, jadi cara kembali ke pesanan Anda adalah melalui toko tersebut.',
            'email'   => [
                'title' => 'Buka email konfirmasi Anda',
                'text'  => 'Email tersebut berisi nomor pesanan dan tautan langsung ke toko tempat Anda memesan.',
            ],
            'status'  => [
                'title' => 'Cek status pesanan',
                'text'  => 'Di halaman toko, pilih “Cek Status Pesanan” di bagian bawah, lalu masukkan nomor pesanan beserta alamat email atau nomor telepon Anda.',
            ],
            'history' => [
                'title' => 'Lihat semua pesanan Anda di toko itu',
                'text'  => 'Pilih “Riwayat Pesanan Saya” dan masukkan alamat email Anda. Kami akan mengirimkan tautan untuk membuka semua pesanan Anda di sana.',
            ],
            'help'    => [
                'title' => 'Tidak menemukan emailnya?',
                'text'  => 'Periksa dulu folder spam atau promosi. Jika tidak ada, hubungi toko: nomor telepon dan alamat emailnya ada di bagian bawah setiap halamannya.',
            ],
        ],
        'owners'           => [
            'title' => 'Punya usaha?',
            'text'  => 'Tampilkan layanan dan produk Anda secara online dengan OtterNova.',
            'cta'   => 'Lihat cara kerjanya',
            'start' => 'Mulai gratis',
        ],
    ],
];
