<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/program', function () {
    return view('program');
});

Route::get('/news', function () {
    return view('news');
});

Route::get('/detailnews', function () {
    return view('detailnews');
});

Route::get('/project', function () {
    return view('project');
});

Route::get('/people', function () {
    return view('people');
});

Route::get('/biografi', function () {
    return view('biografi');
});

Route::get('/editprofile', function () {
    return view('editprofile');
});

Route::get('/indexuser', function () {
    return view('indexuser');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/admin', function () {
    return view('admin');
});