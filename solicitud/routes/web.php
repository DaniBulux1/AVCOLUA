<?php

use Illuminate\Support\Facades\Route;

Route::get('/tarjeta', function () {
    return view('tarjeta');
})->name('tarjeta');

Route::get('/referencias', function () {        
    return view('referencias');
})->name('referencias');




