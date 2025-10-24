<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\errorcontroller;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;


Route::get('/',[usercontroller::class,'index'])->name('home');
Route::get('student',[usercontroller::class,'name'])->name('student');

//Grouping Routes
Route::prefix('student')->name('student.')->controller(usercontroller::class)->group(function(){

    Route::get('edit', 'edit')->name('edit');

    Route::get('update/{id}','update')->name('update');

    Route::get('delete','delete')->name('delete');

});
Route::fallback([errorcontroller::class,'notfound']);



