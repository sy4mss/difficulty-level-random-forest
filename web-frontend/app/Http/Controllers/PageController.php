<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('pages.dashboard');
    }
    
    public function hasilKlasifikasi()
    {
        return view('pages.result');
    }
    public function data()
    {
        return view('pages.data');
    }
    public function klasifikasi()
    {
        return view('pages.klasifikasi');
    }
}
