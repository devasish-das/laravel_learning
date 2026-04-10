<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    function addUser(Request $req){
      echo $req->username;
      echo "<br>";
      echo $req->email;
      echo "<br>";
      echo $req->city;
      echo "<br>";
    } 
}

