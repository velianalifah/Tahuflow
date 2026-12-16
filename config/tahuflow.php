<?php

return [
    // Koordinat lokasi Pabrik Tahu ADR (dapat diubah melalui file .env)
    'factory_name' => env('FACTORY_NAME', 'Pabrik Tahu ADR'),
    'factory_lat'  => (float) env('FACTORY_LAT', -6.9310779644242),
    'factory_lng'  => (float) env('FACTORY_LNG', 107.49279861866759),

    // Jam operasional open order daring (WIB)
    'order_open_hour'  => (int) env('ORDER_OPEN_HOUR', 7),
    'order_close_hour' => (int) env('ORDER_CLOSE_HOUR', 16),

    // Nomor WhatsApp resmi pabrik (format internasional tanpa +, contoh: 6281916415213)
    'factory_whatsapp' => env('FACTORY_WHATSAPP', '6281916415213'),

    // Konfigurasi Payment Gateway (Mode Sandbox / Production via .env)
    'payment_gateway_mode'     => env('PAYMENT_GATEWAY_MODE', 'sandbox'),
    'payment_gateway_key'      => env('PAYMENT_GATEWAY_KEY', ''),
    'payment_gateway_secret'   => env('PAYMENT_GATEWAY_SECRET', ''),
    'payment_gateway_endpoint' => env('PAYMENT_GATEWAY_ENDPOINT', ''),
    'payment_va_expiry_hours'  => (int) env('PAYMENT_VA_EXPIRY_HOURS', 24),
];
