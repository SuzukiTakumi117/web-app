<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('task_index');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/task', function () {
    return view('task_index');
});

Route::get('/task/create', function () {
    return view('task_create');
});
