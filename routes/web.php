<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.master');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/crm', function () {
    return view('crm');
});

Route::get('/ecommerce', function () {
    return view('ecommerce');
});

Route::get('/analytics', function () {
    return view('analytics');
});

Route::get('/crypto', function () {
    return view('crypto');
});

Route::get('/projects', function () {
    return view('projects');
});

Route::get('/nft', function () {
    return view('nft');
});

Route::get('/job', function () {
    return view('job');
});






