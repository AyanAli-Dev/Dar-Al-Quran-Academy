<?php
use Illuminate\Support\Facades\Route;
Route::get('/', function () { return view('welcome'); });
Route::get('/teachers', function () { return view('teachers'); });
Route::get('/admission', function () { return view('admission'); });
Route::get('/admin', function () { return view('admin'); });