<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Informasi Toko
    |--------------------------------------------------------------------------
    | Ubah nilai di .env atau langsung di sini.
    */

    'name' => env('APP_NAME', 'Artha Berkah Jaya'),
    'tagline' => env('STORE_TAGLINE', 'Sembako Lengkap, Harga Terjangkau'),
    'phone' => env('STORE_PHONE', '6281234567890'),   // format internasional tanpa +
    'address' => env('STORE_ADDRESS', 'Jl. Contoh No. 123, Kelurahan Contoh, Kecamatan Contoh, Kota Anda'),
    'maps_url' => env('STORE_MAPS_URL', ''),             // URL Google Maps, kosongkan jika tidak ada
    'hours' => [
        ['days' => 'Senin – Jumat',  'time' => env('STORE_HOURS_WEEKDAY', '07.00 – 21.00')],
        ['days' => 'Sabtu',          'time' => env('STORE_HOURS_SATURDAY', '07.00 – 21.00')],
        ['days' => 'Minggu',         'time' => env('STORE_HOURS_SUNDAY', '08.00 – 20.00')],
    ],
    'description' => env('STORE_DESCRIPTION', 'Kami menyediakan kebutuhan sembako sehari-hari dengan harga terjangkau dan kualitas terpercaya. Melayani pickup langsung di outlet maupun delivery ke alamat Anda.'),

];
