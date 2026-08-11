<?php

use Illuminate\Support\Facades\Route;

 Route::get('/home', function () {
        return view('home');
  
        
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/articles', function () {
    return view('articles');
})->name('articles');

Route::get('/tutorials', function () {
    return view('tutorials');
})->name('tutorials');
