<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    function getuser(){
        return view('user');
    }
    function username($name){
        return view('getuser',['name'=>$name]);
    }    
}

