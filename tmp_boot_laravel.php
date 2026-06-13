<?php
// Boot Laravel application to ensure AppServiceProvider runs
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Carbon\Carbon;

echo 'config(app.timezone): ' . config('app.timezone') . PHP_EOL;
echo 'PHP default timezone: ' . date_default_timezone_get() . PHP_EOL;
echo 'Carbon locale: ' . Carbon::getLocale() . PHP_EOL;
echo 'setlocale LC_TIME: ' . setlocale(LC_TIME, 0) . PHP_EOL;
echo 'Carbon localized date: ' . Carbon::now()->translatedFormat('l, d F Y H:i:s') . PHP_EOL;
