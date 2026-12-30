<?php

/*
 * Prices for the zakat calculator. Set them in .env when you check them, so visitors
 * start with today's nisab already filled in. Leave a price empty and the page asks
 * the visitor for it, as before. Never fill a price that nobody checked.
 */
return [
    // 24 karat gold and silver, in rupees per tola.
    'gold_rate' => env('ZAKAT_GOLD_RATE') ? (float) env('ZAKAT_GOLD_RATE') : null,
    'silver_rate' => env('ZAKAT_SILVER_RATE') ? (float) env('ZAKAT_SILVER_RATE') : null,
    // The day the two prices were checked, as YYYY-MM-DD. Shown next to the prices.
    'rates_checked' => env('ZAKAT_RATES_CHECKED'),

    // The bank deduction nisab the federal government notifies before Ramadan.
    // Ramadan 2026: Rs 503,529 (notified 16 February 2026). Change both lines when the 2027 figure is out.
    'bank_nisab' => (int) env('ZAKAT_BANK_NISAB', 503529),
    'bank_nisab_year' => env('ZAKAT_BANK_NISAB_YEAR', '2026'),
];
