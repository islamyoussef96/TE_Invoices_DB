<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
});


Route::get('/Checklist', function () {
    return view('Checklist');
});


Route::get('/Home', function () {
    return view('HomePage');
});


Route::get('/Sitelist', function () {
    return view('ViewSiteList');
});



Route::get('/Upload-Files', function () {
    return view('UploadFiles');
});

