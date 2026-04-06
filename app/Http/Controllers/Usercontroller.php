<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    function userHome(){
        return view("home");
    }
    function userAbout($name){
        return view("about",["user"=> $name]);
    }  
}

