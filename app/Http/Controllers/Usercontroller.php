<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    function addUser(Request $req){
      echo $req->city;
      echo "<br>";
      echo $req->gender;
      echo "<br>";
      print_r($req->skill);
    } 
}

