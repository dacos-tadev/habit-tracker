<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'today')->middleware('auth')->name('today');
