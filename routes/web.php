<?php

use Illuminate\Support\Facades\Route;

// This directs the home page straight to your dashboard view
Route::get('/', function () {
    return view('dashboard');
});