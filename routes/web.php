<?php

use App\Http\Controllers\DemoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::match([Request::METHOD_GET, Request::METHOD_POST], '/demo', [DemoController::class, 'index'])->name('demo');
