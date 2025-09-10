<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontendcontroller;



route::controller(frontendcontroller::class , )->name('frontend.')->group(function(){

    route::get('/', 'index')->name('index');
    route::get('/about', 'about')->name('about');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
