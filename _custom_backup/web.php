<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/tentang-kami', 'profil')->name('profil');
Route::view('/program', 'program')->name('program');
Route::view('/guru', 'guru')->name('guru');
Route::view('/galeri', 'galeri')->name('galeri');
Route::view('/berita', 'berita')->name('berita');
Route::view('/kontak', 'kontak')->name('kontak');
