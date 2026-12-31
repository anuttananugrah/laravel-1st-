<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authentication;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('login/{name}',function($name){
//     return view ('login',['name'=>$name]);
// });

Route::get('login/{type}',[authentication::class,'login']);
