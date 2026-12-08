<?php

return [
    'name' => env('APP_NAME', 'PropertiGo'),
    'tagline' => 'Listing properti & jadwal survei',
    'logo' => 'P',
    'fonts' => 'https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Lihat rumahnya dulu, baru putuskan.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Listing', 'admin.listings.index', 'home', 'admin.listings.*'],
        ['Jadwal survei', 'admin.viewings.index', 'calendar', 'admin.viewings.*'],
        ['Pengguna', 'admin.users.index', 'users', 'admin.users.*'],
        ['Lihat situs', 'listings.index', 'search', 'listings.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Cari properti', 'listings.index', 'search', 'listings.*'],
        ['Tersimpan', 'saved', 'tag'],
        ['Jadwal survei', 'viewings.index', 'calendar', 'viewings.*'],
    ],

    'demo_notice' => 'Proyek portofolio — semua listing, harga, dan agen adalah data contoh, bukan penawaran nyata.',
];
