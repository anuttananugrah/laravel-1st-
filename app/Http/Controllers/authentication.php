<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class authentication extends Controller
{
    //
    function login($type){
        return view('login',['name' => $type,'type'=>'arun']);
    }
}
