<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello from my first Laravel app!';
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/posts', function () {
    return view('posts', [
        'title' => 'Latest <b>posts</b>',
        'posts' => ['Laravel 13', 'Blade', 'Livewire'],
    ]);
});
