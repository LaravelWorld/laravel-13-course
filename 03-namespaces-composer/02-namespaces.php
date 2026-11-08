<?php

require 'src/Blog/Post.php';
require 'src/Shop/Post.php';

use App\Blog\Post;
use App\Shop\Post as ShopPost;

echo (new Post())->type(), PHP_EOL;
echo (new ShopPost())->type(), PHP_EOL;
echo Post::class, PHP_EOL;
