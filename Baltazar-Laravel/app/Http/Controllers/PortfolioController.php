<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('portfolio.home');
    }

    public function about()
    {
        return view('portfolio.about');
    }

    public function portfolio()
    {
        return view('portfolio.portfolio');
    }

    public function contact()
    {
        return view('portfolio.contact');
    }
}
