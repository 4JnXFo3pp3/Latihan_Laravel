<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\HelloWorldController;
// use App\Http\Controllers\HtmlController;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(HelloWorldController::class)->group(function () {
    Route::get('hello', 'index');
    Route::get('ambilfile', 'ambilFile');
});
Route::controller(HtmlController::class)->group(function () {
    Route::get('getlorem', 'getLorem');
});


Route::get('hello', [HelloWorldController::class, 'index']);
Route::get('ambilfile', [HelloWorldController::class, 'ambilFile']);
