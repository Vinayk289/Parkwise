<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function liveMap()
    {
        return view('live-map');
    }

    public function liveParking($id)
    {
        return view('live-parking', compact('id'));
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function contact()
    {
        return view('contact');
    }

    public function features()
    {
        return view('features');
    }
}
