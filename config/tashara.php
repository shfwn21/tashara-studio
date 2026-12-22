<?php

/*
|--------------------------------------------------------------------------
| Pengaturan Tashara Studio
|--------------------------------------------------------------------------
| GANTI nomor WhatsApp dan data rekening di bawah ini dengan data asli
| sebelum dikumpulkan / dipakai pelanggan.
*/

return [
    'name' => 'Tashara Studio',
    'tagline' => 'Abadikan momen terbaikmu bersama Tashara Studio',

    // Format internasional tanpa tanda + dan tanpa 0 di depan (62 = Indonesia)
    'whatsapp' => env('TASHARA_WHATSAPP', '6281234567890'),
    'whatsapp_display' => env('TASHARA_WHATSAPP_DISPLAY', '0812-3456-7890'),

    'instagram' => 'https://www.instagram.com/tasharastudio',
    'instagram_handle' => '@tasharastudio',

    // Aturan pembayaran
    'dp_percent' => 30,   // DP 30% dari total harga
    'dp_hours' => 24,     // batas waktu bayar DP setelah booking dibuat (jam)

    // Rekening tujuan transfer (CONTOH - ganti dengan rekening asli)
    'banks' => [
        ['name' => 'BCA',     'number' => '0000000000', 'holder' => 'Tashara Studio'],
        ['name' => 'BRI',     'number' => '0000000000', 'holder' => 'Tashara Studio'],
        ['name' => 'Mandiri', 'number' => '0000000000', 'holder' => 'Tashara Studio'],
    ],
];
