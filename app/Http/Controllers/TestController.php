<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {

        $test = "sajjad";
        return $test;
    }

    public function showProfile()
    {
        //return view('profile');
//        $username = "Sajjad";
//        return view('profile',['username' => $username]);
        $arr = ['sjd','ali','reza','sara'];
        return view('profile',compact('arr'));

    }
}
