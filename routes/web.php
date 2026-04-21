<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;


Route::view( '/', 'homepage');
Route::view( '/ tentang_saya', 'Aboutme');
route::resource('/location',LocationController::class);
route::resource('/condition',ConditionController::class);
route::resource('/category',CategoryController::class);