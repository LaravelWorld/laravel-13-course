<?php

require 'vendor/autoload.php';

use App\Blog\Post;
use App\Shop\Post as ShopPost;

echo (new Post())->type(), PHP_EOL;
echo (new ShopPost())->type(), PHP_EOL;
