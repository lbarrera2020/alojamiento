<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;

class HomeController extends Controller
{
    public function index()
    {
        $featuredAccommodations = Accommodation::active()
            ->take(6)
            ->get();
            
        return view('welcome', compact('featuredAccommodations'));
    }
}