<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function show($title)
    {



        // Return the view and pass the portfolio data to the view
        return view('portfolio-details-v1', compact('item'));
    }
}
