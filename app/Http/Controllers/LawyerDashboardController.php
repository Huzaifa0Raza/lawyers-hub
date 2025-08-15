<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LawyerDashboardController extends Controller
{
    public function index()
    {
        return view('layouts.laywerProdile');

    }
}