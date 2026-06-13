<?php
require __DIR__ . '/vendor/autoload.php';
use Carbon\Carbon;

echo 'PHP default timezone: ' . date_default_timezone_get() . PHP_EOL;
echo 'Carbon now (ISO): ' . Carbon::now()->toDateTimeString() . PHP_EOL;
echo 'Carbon localized date: ' . Carbon::now()->translatedFormat('l, d F Y H:i:s') . PHP_EOL;
echo 'Carbon locale: ' . Carbon::getLocale() . PHP_EOL;
