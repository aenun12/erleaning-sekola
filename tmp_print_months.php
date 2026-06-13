<?php
require __DIR__ . '/vendor/autoload.php';
use Carbon\Carbon;

// Set locale if available (won't fail if not)
setlocale(LC_TIME, 'id_ID.UTF-8');

for ($i = 5; $i >= 0; $i--) {
    // Use startOfMonth to match controller logic and avoid end-of-month overflow
    $date = Carbon::now()->startOfMonth()->subMonths($i);
    echo sprintf("i=%d | iso=%s | month=%02d | year=%d | label=%s\n", $i, $date->toDateString(), $date->month, $date->year, $date->translatedFormat('M Y'));
}
