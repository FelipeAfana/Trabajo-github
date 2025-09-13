<?php

use App\Http\Controllers\InformacionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Felipe', [InformacionController::class, "info"]);
