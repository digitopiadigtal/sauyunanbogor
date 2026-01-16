<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PplController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('ppl.dashboard');
    }
}
