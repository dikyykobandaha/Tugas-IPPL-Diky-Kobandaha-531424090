<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Restaurant identity
    |--------------------------------------------------------------------------
    | Shown on the public digital menu page. Change the values in .env when
    | the application is used by a real restaurant or cafe.
    */

    'name' => env('RESTAURANT_NAME', 'Rasa Nusantara'),

    'tagline' => env('RESTAURANT_TAGLINE', 'Masakan rumahan Indonesia, disajikan hangat setiap hari.'),

    'description' => env(
        'RESTAURANT_DESCRIPTION',
        'Kami memasak dengan bumbu segar dan bahan pilihan. Pindai QR Code di meja Anda untuk melihat menu terbaru, tanpa perlu unduh aplikasi.'
    ),

    'hours' => env('RESTAURANT_HOURS', 'Setiap hari, 09.00 - 22.00 WIB'),

    'address' => env('RESTAURANT_ADDRESS', 'Jl. Melati No. 12, Bandung'),
];
