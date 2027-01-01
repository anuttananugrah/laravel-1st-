<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class looping_conditions extends Controller
{
    //
    function loop(){
        $items=['apple','banana'];
        return view('looping_conditions',['items'=>$items]);
    }
}
