<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(){
        $fruits = ['apple', 'orange', 'lemon'];
        return view('index', compact('fruits'));
    }

}
