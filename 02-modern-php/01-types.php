<?php
declare(strict_types=1);

function total(int $price, int $qty): int
{
    return $price * $qty;
}

echo total(50, 3), PHP_EOL;
echo total('50', 3), PHP_EOL;
