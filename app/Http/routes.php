<?php

use Illuminate\Support\Facades\Route;

Route::get('/salam',function(){
    return view('welcome');
})
;
Route::get('role',[
   'middleware' => 'Role:editor',
   'uses' => 'TestController@index',
]);
