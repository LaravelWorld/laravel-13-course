<?php

require 'legacy/blog-post.php';
require 'legacy/shop-post.php';

echo (new Post())->type(), PHP_EOL;
