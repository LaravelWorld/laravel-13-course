<?php
declare(strict_types=1);

$prices = [100, 250, 40, 600];

$withTax = array_map(fn (int $price) => $price * 1.15, $prices);
$expensive = array_filter($prices, fn (int $price) => $price > 200);

echo implode(', ', $withTax), PHP_EOL;
echo implode(', ', $expensive), PHP_EOL;
