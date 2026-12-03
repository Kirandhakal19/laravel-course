<?php

use Illuminate\Support\Facades\Route;

// MATERNITY WEBSITE (NURTURE)
Route::get('/nurture', function () {
    return view('nurture.home');
});

// NURTURE ADMIN PAGE
Route::get('/admin/nurture', function () {
    return view('nurture.admin.products');
});