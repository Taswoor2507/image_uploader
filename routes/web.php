<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('images.index');
});


Route::controller(ImageController::class)->group(function(){
    Route::get('/images' , 'index')->name('images.index');
    Route::post("/images","store")->name("images.store");
});