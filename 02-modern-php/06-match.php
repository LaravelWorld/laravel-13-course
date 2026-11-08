<?php
declare(strict_types=1);

function label(int $code): string
{
    return match ($code) {
        200 => 'OK',
        404 => 'Not Found',
        500 => 'Server Error',
        default => 'Unknown',
    };
}

echo label(200), PHP_EOL;
echo label(404), PHP_EOL;
echo label(418), PHP_EOL;
