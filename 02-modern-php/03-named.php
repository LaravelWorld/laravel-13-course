<?php
declare(strict_types=1);

function slug(
    string $title,
    string $separator = '-',
    bool $lower = true,
): string {
    $slug = str_replace(' ', $separator, $title);

    return $lower ? strtolower($slug) : $slug;
}

echo slug('Hello World'), PHP_EOL;
echo slug('Hello World', lower: false), PHP_EOL;
