<?php

require 'vendor/autoload.php';

use Carbon\Carbon;

$launch = Carbon::parse('2026-11-20');

echo $launch->format('l, d F Y'), PHP_EOL;
echo $launch->addDays(7)->format('l, d F Y'), PHP_EOL;
