<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourierController;

Route::get('/', function () {
    return view('welcome');
});
