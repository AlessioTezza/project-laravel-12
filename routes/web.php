<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return '<h1> Hello World, Laravel 12  </h1>';
});


Route::get('/helloview', function () {return view('hello');
});

Route::get('/hellocontrol', [HelloController::class, 'showHello']);

Route::get('/', [WelcomeController::class, 'index']);