<?php
declare(strict_types=1);

final class Author
{
    public function __construct(public string $name) {}
}

final class Post
{
    public function __construct(public ?Author $author = null) {}
}

$withAuthor = new Post(new Author('Mohamed'));
$noAuthor = new Post();

echo $withAuthor->author?->name ?? 'Guest', PHP_EOL;
echo $noAuthor->author?->name ?? 'Guest', PHP_EOL;
