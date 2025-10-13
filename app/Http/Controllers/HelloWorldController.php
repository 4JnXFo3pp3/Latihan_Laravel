<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloWorldController extends Controller
{
    function index()
    {
        return "Selamat Belajar Laravel 12";
    }

    function ambilFile()
    {
        return view('ambilfile');
    }
}
