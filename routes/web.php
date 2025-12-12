<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello',function (){
    return 'Bonjour Laravel!';
});

Route::get('/user/{name}',function($name){
    return 'Bonjour '.$name.'!';
});

Route::get('/user/{name?}',function($name='Guest'){
   return 'Bonjour '.$name.'!';
});

Route::get('/about',function(){
    return view('about');
});

Route::get('/contact',function(){
    $email='contact@example.com';
    return view('contact',['email'=>$email]);
});
