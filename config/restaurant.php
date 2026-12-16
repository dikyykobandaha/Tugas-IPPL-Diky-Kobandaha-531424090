<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Restaurant identity
    |--------------------------------------------------------------------------
    | Shown on the public digital menu page. Change the values in .env when
    | the application is used by a real restaurant or cafe.
    */

    'name' => env('RESTAURANT_NAME', 'Rumah Makan Om Calle'),

    'tagline' => env('RESTAURANT_TAGLINE', 'Masakan rumahan Indonesia, disajikan hangat setiap hari.'),

    'description' => env(
        'RESTAURANT_DESCRIPTION',
        'Pindai QR Code di meja Anda untuk melihat menu terbaru.'
    ),

    'hours' => env('RESTAURANT_HOURS', 'Setiap hari, 08.00 - 00.00 WIB'),

    'address' => env('RESTAURANT_ADDRESS', 'Jl. Pangeran Hidayat, Kota Tengah, Kota Gorontalo, Gorontalo, Indonesia '),
];
