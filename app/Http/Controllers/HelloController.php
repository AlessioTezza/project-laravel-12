<?php
namespace App\Http\Controllers;

class HelloController extends Controller
{
    public function showHello()
    {
        return view('hello');
    }
}