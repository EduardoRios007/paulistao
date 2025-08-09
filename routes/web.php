<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');  
});


Route::get('/tabela', function () {
    return view('tabela'); 
});