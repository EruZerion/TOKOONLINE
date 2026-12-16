<?php

namespace App\Http\Controllers;

class HelloWorldController extends Controller
{
    public function index()
    {
        return "Selamat Belajar Framework Laravel 10";
    }

    public function ambilFile()
    {
        return view('ambilfile');
    }
}
