<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// This also works but 
// Route::view('/home','home');

//redirect route
Route::redirect('home','/');


Route::get('/about/{name}', function($name){
   
    return view('about',['name'=>$name]);
});