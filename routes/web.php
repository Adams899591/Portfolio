<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


// Route::view('/', 'livewire.home')->name('portfolio');