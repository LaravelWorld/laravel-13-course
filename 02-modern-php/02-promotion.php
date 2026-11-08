<?php
declare(strict_types=1);

final class Post
{
    public function __construct(
        public readonly string $title,
        public readonly int $views = 0,
    ) {}
}

$post = new Post(title: 'Laravel 13', views: 120);
echo $post->title, ' - ', $post->views, PHP_EOL;

$post->title = 'PHP';
