<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display guru dashboard.
     */
    public function index()
    {
        return view('guru.dashboard');
    }
}
