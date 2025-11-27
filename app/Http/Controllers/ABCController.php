<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ABCController extends Controller
{
    public function setCookie(Request $request) {
      $minutes = 1;
      $response = new Response('Hello World');
      $response->withCookie(cookie('name', 'virat', $minutes));
      return $response;}
    public function deleteCookie(Request $request) {

      $response = new Response('Deleted');
      $response->withCookie(cookie('name', '', -1));
      return $response;
   }

   public function getCookie(Request $request) {
      $value = $request->cookie('name');
      echo $value;
   }
   public function form(){
    return view('child');
    
   }
   public function store(Request $request){
    $namef = $request->input(key: 'firstName');
    echo 'FirstName: '.$namef;
    $namel = $request->input(key: 'lastname');
    echo 'LastName: '.$namel;
    $a = $request->input(key: 'a');
    $b = $request->input(key: 'b');
    echo "Total :".$a+$b;

   }
}
