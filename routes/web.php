<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usercontroller;

Route::get('/', function () {
    return view('welcome');
});

// This also works but 
// Route::view('/home','home');
Route::view('/about','about');
Route::view('home','home');

Route::get('user-home',[Usercontroller::class,'userHome']);
Route::get('user-about/{name}',[Usercontroller::class,'userAbout']);
//redirect route
// Route::redirect('home','/');


// Route::get('/about/{name}', function($name){
   
//     return view('about',['name'=>$name]);
// });

// Route::get('user',[Usercontroller::class,'getuser']);
// Route::get('user/{name}',[Usercontroller::class,'username']);