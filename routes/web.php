<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/teacher', function () {
    return view('teacher');
});
Route::get('/student', function () {
    return view('student');
});
Route::get('/activity', function () {
    return view('activity');
});
Route::get('/studentact', function () {
    return view('StudentAct');
});
