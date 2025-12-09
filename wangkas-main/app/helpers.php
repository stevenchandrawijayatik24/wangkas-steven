<?php

use Illuminate\Support\Number;

if (!function_exists('local_amount_format')) {
    function local_amount_format($amount)
    {
        // --- KODE LAMA (YANG BIKIN ERROR) ---
        // return Number::currency($amount, 'IDR', 'id');
        
        // --- KODE BARU (SOLUSI) ---
        // Ini menggunakan fungsi PHP dasar, tidak butuh extension intl
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}