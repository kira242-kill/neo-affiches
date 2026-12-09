<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\CinemaController@home') -> name('home');
Route::get('/galerie', 'App\Http\Controllers\CinemaController@galerie') -> name('galerie');
Route::get('/contact', 'App\Http\Controllers\CinemaController@contact') -> name('contact');
Route::get('/a-propos', 'App\Http\Controllers\CinemaController@apropos') -> name('a-propos');